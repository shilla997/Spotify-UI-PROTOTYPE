#!/usr/bin/env bash

echo "Installing Composer dependencies..."
composer install --no-dev --working-dir=/var/www/html

echo "Caching Laravel configuration..."
php artisan config:cache

echo "Caching Laravel routes..."
php artisan route:cache