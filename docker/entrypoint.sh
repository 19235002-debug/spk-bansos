#!/bin/sh
set -e

cd /var/www/html

[ -f .env ] || cp .env.docker.example .env

php artisan config:clear >/dev/null 2>&1 || true

if [ -z "$APP_KEY" ] && ! grep -q '^APP_KEY=base64:' .env; then
    php artisan key:generate --force
fi

mkdir -p /data
touch /data/database.sqlite
chown -R www-data:www-data storage bootstrap/cache /data public/uploads

php artisan migrate --force

# Auto-seed initial admin, criteria, warga & settings only on empty database
if [ "$(php -r "require 'vendor/autoload.php'; \$app = require 'bootstrap/app.php'; \$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap(); echo App\Models\User::count();")" = "0" ]; then
    php artisan db:seed --force
fi

[ -L public/storage ] || php artisan storage:link

if [ "$APP_OPTIMIZE" = "1" ]; then
    php artisan optimize
fi

exec "$@"
