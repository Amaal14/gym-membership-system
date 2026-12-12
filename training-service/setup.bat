@echo off
rem first time only: installs the packages and creates the database with the test data
call composer install
if not exist storage\framework\sessions mkdir storage\framework\sessions
if not exist .env copy .env.example .env
php artisan key:generate
if not exist database\database.sqlite type nul > database\database.sqlite
php artisan migrate:fresh --seed --force
pause
