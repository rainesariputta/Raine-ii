@echo off
cd /d "%~dp0"
if exist public\hot del public\hot
start http://127.0.0.1:8000
php artisan serve
pause
