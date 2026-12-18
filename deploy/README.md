# Running Bluffinch on your own server

One Ubuntu 24.04 server runs everything: nginx, PHP, the Reverb live-push server and an SQLite database file.
A 2 GB server is the starting point for 20 rooms at once; the load test below tells you whether yours keeps up.

## 1. Install

```sh
sudo apt update
sudo apt install nginx php8.3-fpm php8.3-cli php8.3-sqlite3 php8.3-mbstring php8.3-xml php8.3-curl php8.3-zip \
    unzip git sqlite3 supervisor certbot python3-certbot-nginx
curl -sS https://getcomposer.org/installer | sudo php -- --install-dir=/usr/local/bin --filename=composer
curl -fsSL https://deb.nodesource.com/setup_22.x | sudo bash - && sudo apt install nodejs
sudo ufw allow OpenSSH && sudo ufw allow 'Nginx Full' && sudo ufw enable
```

Reverb listens on 127.0.0.1:8080 only, so that port stays closed to the outside.

## 2. Code and settings

```sh
sudo adduser --disabled-password --gecos '' bluffinch
sudo mkdir -p /var/www/bluffinch && sudo chown bluffinch: /var/www/bluffinch
sudo -iu bluffinch
git clone <your repository> /var/www/bluffinch && cd /var/www/bluffinch
cp .env.example .env && composer install --no-dev && php artisan key:generate
```

Then change these lines in `.env`. Make the two Reverb values with `openssl rand -hex 16` each.

```ini
APP_ENV=production
APP_DEBUG=false
APP_URL=https://bluffinch.example
APP_OPERATOR="Who runs the game, as the privacy page should name them"
APP_CONTACT_EMAIL=an address you read

LOG_STACK=daily
LOG_DAILY_DAYS=14
LOG_LEVEL=warning
SESSION_SECURE_COOKIE=true

REVERB_APP_KEY=<random>
REVERB_APP_SECRET=<random>
REVERB_HOST=127.0.0.1
REVERB_PORT=8080
REVERB_SCHEME=http
VITE_REVERB_HOST=
VITE_REVERB_PORT=443
VITE_REVERB_SCHEME=https
```

The game talks to Reverb directly on the server; phones reach it through nginx on the same domain.
The privacy page promises that logs are deleted after 14 days, so keep `LOG_DAILY_DAYS` and nginx's own log rotation
(14 days on Ubuntu) at 14 or lower.

## 3. Services

Replace `bluffinch.example` in `nginx.conf` first.

```sh
sudo cp deploy/nginx.conf /etc/nginx/sites-available/bluffinch
sudo ln -s /etc/nginx/sites-available/bluffinch /etc/nginx/sites-enabled/
sudo rm /etc/nginx/sites-enabled/default
sudo cp deploy/php-fpm.conf /etc/php/8.3/fpm/pool.d/bluffinch.conf
sudo cp deploy/supervisor.conf /etc/supervisor/conf.d/bluffinch.conf
sudo cp deploy/cron /etc/cron.d/bluffinch
sudo systemctl restart php8.3-fpm && sudo nginx -t && sudo systemctl reload nginx
sudo certbot --nginx -d bluffinch.example
```

## 4. Deploy

As the bluffinch user, the first time and after every change:

```sh
bash /var/www/bluffinch/deploy/deploy.sh
sudo supervisorctl reread && sudo supervisorctl update   # the first time only
php artisan reviewer:add you@example.com                 # the first time only, for /reports
```

The script stops if debug pages are on or the privacy page would name nobody. It loads newly approved questions and
restarts Reverb. Changes to `.env` take effect on the next deploy.

## 5. Before launch

1. Approve at least 3 English questions, deploy, and check the count the script prints.
2. Run the load test from your own computer. It opens 20 rooms of 12 players and plays 3 rounds in each:
   ```sh
   node tests/Load/load-test.mjs --url=https://bluffinch.example --ws=wss://bluffinch.example --key=<REVERB_APP_KEY>
   ```
   It ends with PASSED when every room finished, no request failed, no connection dropped and 95% of requests took
   under a second. One address may open 20 rooms an hour; to run it again sooner, run `php artisan cache:clear` on the server.
3. Play one game with phones on different networks, for example one on Wi-Fi and one on mobile data.

## Day to day

- **Errors:** `tail -f /var/www/bluffinch/storage/logs/laravel-$(date +%F).log`. Reverb writes to `storage/logs/reverb.log`.
- **Backups:** a copy of the database lands in `storage/backups` every night and 14 are kept. Copy them off the server.
- **Reports:** open `/reports` regularly. Unreviewed reports are deleted after 30 days.
- **A CDN or load balancer in front:** every player would then share its address and the room limits would hit everyone.
  Add `$middleware->trustProxies(at: [...its addresses...]);` in `bootstrap/app.php` first.
