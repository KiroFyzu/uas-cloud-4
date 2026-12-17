#!/bin/sh
set -e

if [ -f /run/secrets/lms_key ]; then export APP_KEY="$(cat /run/secrets/lms_key)"; fi
cd /var/www/html

# Ensure writable directories exist
mkdir -p storage/framework/cache/data \
         storage/framework/sessions \
         storage/framework/views \
         storage/logs \
         storage/app/public \
         bootstrap/cache \
         database/data

# Create .env from .env.example if not mounted
if [ ! -f .env ] && [ -f .env.example ]; then
    cp .env.example .env
fi

# Generate APP_KEY if empty in both env and .env
if [ -z "$APP_KEY" ]; then
    if ! grep -q "^APP_KEY=base64:" .env 2>/dev/null; then
        php artisan key:generate --force --no-interaction
    fi
fi

# Initialize SQLite database if using sqlite
if [ "${DB_CONNECTION:-sqlite}" = "sqlite" ]; then
    DB_PATH="${DB_DATABASE:-/var/www/html/database/data/database.sqlite}"
    mkdir -p "$(dirname "$DB_PATH")"
    if [ ! -f "$DB_PATH" ]; then
        touch "$DB_PATH"
    fi
fi

chown -R www-data:www-data storage bootstrap/cache database/data

# Run database migrations and seeders safely
php artisan migrate --force --no-interaction || true
php artisan db:seed --force --no-interaction || true

# Optimize routes & views
php artisan view:cache || true

exec /usr/bin/supervisord -c /etc/supervisord.conf
