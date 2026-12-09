@echo off
cd /d "%~dp0"
call composer install || goto :gagal
if not exist .env copy .env.example .env
php artisan key:generate || goto :gagal
if not exist database\database.sqlite type nul > database\database.sqlite
php artisan migrate --force || goto :gagal
call npm install || goto :gagal
call npm run build || goto :gagal
echo.
echo Done. Now run start.bat
pause
exit /b 0
:gagal
echo.
echo Install failed. Read the error above.
pause
exit /b 1
