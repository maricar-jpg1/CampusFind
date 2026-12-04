#!/bin/sh

set -e

cd /var/www/html

echo "Preparing CampusFind..."

# Create Laravel storage directories
mkdir -p storage/framework/cache
mkdir -p storage/framework/sessions
mkdir -p storage/framework/views
mkdir -p storage/logs
mkdir -p bootstrap/cache

# Set Laravel permissions
chown -R www-data:www-data storage bootstrap/cache

echo "Creating storage link..."
php artisan storage:link || true

echo "Clearing old Laravel caches..."
php artisan optimize:clear

echo "Caching Laravel configuration..."
php artisan config:cache

# Handle SQLite permissions if SQLite is used
if [ "$DB_CONNECTION" = "sqlite" ]; then
    mkdir -p "$(dirname "$DB_DATABASE")"
    touch "$DB_DATABASE"
    chown www-data:www-data "$DB_DATABASE"
fi

echo "Running database migrations..."
php artisan migrate --force

echo "Seeding production categories..."
php artisan db:seed --class=CategorySeeder --force

echo "Starting CampusFind..."
exec /usr/bin/supervisord -c /etc/supervisor/conf.d/supervisord.conf
