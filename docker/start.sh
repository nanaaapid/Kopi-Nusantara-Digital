#!/bin/sh

set -eu

PORT="${PORT:-10000}"

# Configure Apache to use Render's port
sed -i "s/^Listen 80$/Listen ${PORT}/" \
    /etc/apache2/ports.conf

sed -i "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/" \
    /etc/apache2/sites-available/000-default.conf

cd /var/www/html

# Prepare Laravel
php artisan config:clear

# Run pending migrations
php artisan migrate --force

# Start Apache
exec apache2-foreground
