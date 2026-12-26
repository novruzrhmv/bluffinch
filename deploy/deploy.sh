#!/usr/bin/env bash
# Deploys Bluffinch on the server. GitHub Actions runs it over SSH as the bluffinch user once the tests pass:
#
#   cd /usr/internet/bluffinch.yusifli.com/htdocs && ./deploy/deploy.sh <commit-sha>
#
# Without a sha it deploys the newest commit on main. Safe to run twice.
set -euo pipefail

# Bash reads the whole function before running it, so the merge replacing this file can't garble a deploy in progress.
main() {
    cd "$(dirname "$0")/.."

    # Refuse to go live with debug pages switched on or a privacy page that names nobody.
    for setting in APP_ENV=production APP_DEBUG=false; do
        grep -qx "$setting" .env || { echo ".env must contain $setting"; exit 1; }
    done
    for name in APP_URL APP_KEY APP_OPERATOR APP_CONTACT_EMAIL REVERB_APP_KEY VITE_REVERB_HOST VITE_REVERB_PORT; do
        grep -Eq "^${name}=.+" .env || { echo ".env needs a value for $name"; exit 1; }
    done

    local before
    before=$(git rev-parse HEAD)
    git fetch --quiet origin main
    git merge --ff-only --quiet "${1:-origin/main}"

    # A new version of this script may have just arrived: finish the deploy with that one.
    if [ -z "${DEPLOY_REEXEC:-}" ] && ! git diff --quiet "$before" HEAD -- deploy/deploy.sh; then
        exec env DEPLOY_REEXEC=1 ./deploy/deploy.sh "$@"
    fi

    composer install --no-dev --optimize-autoloader --no-interaction
    npm ci --no-audit --no-fund
    npm run build
    touch database/database.sqlite
    php artisan migrate --force
    php artisan db:seed --class=QuestionSeeder --force
    php artisan optimize
    # Reverb exits and systemd starts it again on the new code. PHP-FPM needs no reload: OPcache checks file times.
    php artisan reverb:restart

    echo "Deployed $(git rev-parse --short HEAD). Questions players can get: $(sqlite3 database/database.sqlite 'select count(*) from questions where retired_at is null')"
}

main "$@"
