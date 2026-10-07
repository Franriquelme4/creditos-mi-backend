#!/bin/sh
set -e

cd /var/www/html

echo "[entrypoint] Running Laravel startup tasks..."

php artisan migrate --force --no-interaction
php artisan db:seed --force --no-interaction
php artisan storage:link || true
php artisan config:cache
php artisan route:cache

echo "[entrypoint] Laravel startup tasks completed."
