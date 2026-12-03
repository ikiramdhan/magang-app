#!/usr/bin/env bash
# Pemakaian di server: git pull && bash deploy.sh
set -e
cd "$(dirname "$0")"

composer install --no-dev --optimize-autoloader --no-interaction
php artisan migrate --force
[ -e public/storage ] || ln -s ../storage/app/public public/storage
php artisan optimize:clear
php artisan optimize
echo "Deploy selesai."
