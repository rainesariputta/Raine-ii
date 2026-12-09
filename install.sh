#!/usr/bin/env sh
set -e
cd "$(dirname "$0")"
composer install
[ -f .env ] || cp .env.example .env
php artisan key:generate
[ -f database/database.sqlite ] || touch database/database.sqlite
php artisan migrate --force
npm install
npm run build
echo "Done. Run: php artisan serve"
