#!/usr/bin/env bash
# Run on the server as the bluffinch user, from anywhere: bash /var/www/bluffinch/deploy/deploy.sh
set -euo pipefail
cd "$(dirname "$0")/.."

# Refuse to go live with debug pages switched on or a privacy page that names nobody.
for setting in APP_ENV=production APP_DEBUG=false; do
    grep -qx "$setting" .env || { echo ".env must contain $setting"; exit 1; }
done
for name in APP_URL APP_KEY APP_OPERATOR APP_CONTACT_EMAIL REVERB_APP_KEY VITE_REVERB_PORT; do
    grep -Eq "^${name}=.+" .env || { echo ".env needs a value for $name"; exit 1; }
done

git pull --ff-only
composer install --no-dev --optimize-autoloader --no-interaction
npm ci
npm run build
touch database/database.sqlite
php artisan migrate --force
php artisan db:seed --class=QuestionSeeder --force
php artisan optimize
php artisan reverb:restart

echo "Deployed $(git rev-parse --short HEAD). Questions players can get: $(sqlite3 database/database.sqlite 'select count(*) from questions')"
