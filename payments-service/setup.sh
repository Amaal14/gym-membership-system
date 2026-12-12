#!/bin/sh
# first time only (Mac / Linux)
composer install
mkdir -p storage/framework/sessions
[ -f .env ] || cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate:fresh --seed --force
