#!/bin/sh
set -e

cd /var/www/html

# Install Composer deps if vendor was wiped by the bind mount
if [ ! -f vendor/autoload.php ]; then
    composer install --no-dev --optimize-autoloader --no-interaction
fi

# artisan key:generate needs a .env file to write into
if [ ! -f .env ]; then
    cp .env.example .env
fi

# Generate APP_KEY if not provided via docker env
if [ -z "$APP_KEY" ]; then
    php artisan key:generate --force
fi

chown -R www-data:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache

php artisan migrate --force
php artisan db:seed --force --class=DatabaseSeeder 2>/dev/null || true
php artisan storage:link --force 2>/dev/null || true

apache2-foreground
