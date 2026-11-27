#!/usr/bin/env bash

set -e

echo "Installing Laravel dependencies..."
composer install --no-dev --optimize-autoloader --no-interaction

echo "Creating Laravel storage link..."
php artisan storage:link || true

echo "Caching configuration..."
php artisan config:cache

echo "Running database migrations..."
php artisan migrate --force

echo "CampusFind deployment setup completed!"
