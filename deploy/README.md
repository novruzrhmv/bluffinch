# Running Bluffinch

Bluffinch runs on the shared CentOS server behind Cloudflare, next to the other sites, and copies their layout:

- `/usr/internet/bluffinch.yusifli.com` links to `/mnt/HC_Volume_107078586/bluffinch` on the storage volume, because the
  root disk is nearly full. It is the home of the `bluffinch` user, who owns everything in it.
- `htdocs/` is a git checkout of `main`. The SQLite database is `htdocs/database/database.sqlite`.
- `logs/` holds nginx's and PHP's logs, `backups/` the nightly database copies. Laravel logs to `htdocs/storage/logs`.
- PHP runs in its own pool, Reverb on 127.0.0.1:8081 as a systemd service. Cloudflare ends HTTPS; nginx serves port 80.

## Deploying

Every push to `main` runs the tests on GitHub Actions and then `deploy/deploy.sh` on the server over SSH, as the
`bluffinch` user. By hand, on the server:

```sh
sudo -iu bluffinch
cd htdocs && ./deploy/deploy.sh
```

The script stops if debug pages are on or the privacy page would name nobody. It loads newly approved questions and
restarts Reverb. Changes to `.env` take effect on the next deploy.

The workflow needs these repository secrets: `DEPLOY_SSH_KEY` (a private key whose public half is in the bluffinch user's
`.ssh/authorized_keys`), `DEPLOY_KNOWN_HOSTS` (the server's host key line), `DEPLOY_HOST` and `DEPLOY_PORT`.

## First-time setup, as root

```sh
useradd -m -d /mnt/HC_Volume_107078586/bluffinch -s /bin/bash -c "Tenant account for bluffinch.yusifli.com" bluffinch
chmod 755 /mnt/HC_Volume_107078586/bluffinch
ln -s /mnt/HC_Volume_107078586/bluffinch /usr/internet/bluffinch.yusifli.com
sudo -iu bluffinch git clone https://github.com/novruzrhmv/bluffinch.git htdocs
sudo -iu bluffinch mkdir logs
```

Then, as bluffinch, `cp .env.example .env`, set the lines below, run `composer install --no-dev` and
`php artisan key:generate`. Make the Reverb id, key and secret with `openssl rand -hex 16` each.

```ini
APP_ENV=production
APP_DEBUG=false
APP_URL=https://bluffinch.yusifli.com
APP_OPERATOR="Who runs the game, as the privacy page should name them"
APP_CONTACT_EMAIL=an address you read

LOG_STACK=daily
LOG_DAILY_DAYS=14
LOG_LEVEL=warning
SESSION_SECURE_COOKIE=true

REVERB_APP_ID=<random>
REVERB_APP_KEY=<random>
REVERB_APP_SECRET=<random>
REVERB_HOST=127.0.0.1
REVERB_PORT=8081
REVERB_SCHEME=http
VITE_REVERB_HOST=bluffinch.yusifli.com
VITE_REVERB_PORT=443
VITE_REVERB_SCHEME=https
```

Run `./deploy/deploy.sh` once, then put the services in place, as root:

```sh
cd /usr/internet/bluffinch.yusifli.com/htdocs/deploy
cp php-fpm.conf /etc/php-fpm.d/bluffinch.conf
cp nginx.conf /etc/nginx/sites-available/bluffinch.yusifli.com.conf
cp bluffinch-reverb.service /etc/systemd/system/
cp cron /etc/cron.d/bluffinch
cp logrotate /etc/logrotate.d/bluffinch
php-fpm -t && nginx -t && systemctl reload php-fpm nginx
systemctl daemon-reload && systemctl enable --now bluffinch-reverb
sudo -iu bluffinch bash -c 'cd htdocs && php artisan reviewer:add you@example.com'   # who may open /reports
```

The reloads are graceful, but they touch every site on the server: check the others still answer afterwards.

To take Bluffinch off the server, delete those five files, reload php-fpm and nginx, and
`systemctl disable --now bluffinch-reverb`.

## Load test

From your own computer:

```sh
node tests/Load/load-test.mjs --url=https://bluffinch.yusifli.com --ws=wss://bluffinch.yusifli.com --key=<REVERB_APP_KEY> --rooms=2 --players=10
```

It ends with PASSED when every room finished, no request failed, no connection dropped and 95% of requests took under a
second. One address may open 20 rooms an hour; to run it again sooner, run `php artisan cache:clear` on the server.

## Day to day

- **Errors:** `htdocs/storage/logs/laravel-<date>.log`. Reverb: `journalctl -u bluffinch-reverb`.
- **Backups:** a copy of the database lands in `backups/` every night and 14 are kept. Copy them off the server too.
- **Reports:** open `/reports` regularly. Unreviewed reports are deleted after 30 days.
- **Visitor addresses:** nginx takes each player's address from Cloudflare's header
  (`/etc/nginx/conf.d/00-cloudflare-real-ip.conf`), so the room limits count players, not Cloudflare. Don't add
  `trustProxies` in `bootstrap/app.php`: anyone could then claim any address.
