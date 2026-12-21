#!/bin/sh
set -e

PORT="${PORT:-10000}"

# Configure Apache to listen on Render's assigned PORT
sed -i "s/Listen 80/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/:80>/:${PORT}>/" /etc/apache2/sites-available/000-default.conf

# Cache config, routes, and views at startup so runtime env vars are picked up
php artisan package:discover --ansi || true
php artisan config:cache
php artisan route:cache
php artisan view:cache

exec apache2-foreground
