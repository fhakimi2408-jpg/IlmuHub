@echo off
title IlmuHub Academic Platform - Server
echo ========================================================
echo   Starting IlmuHub Web Application Server...
echo ========================================================
echo.

set "PATH=C:\laragon\bin\php\php-8.5.6-Win32-vs17-x64;C:\laragon\bin\composer;C:\laragon\bin\nodejs\node-v22;C:\laragon\bin\git\cmd;%PATH%"

echo Checking PHP version...
php -v
echo.

echo Opening IlmuHub in your default browser...
start http://127.0.0.1:8000

echo Starting Laravel server on http://127.0.0.1:8000 ...
php artisan serve --host=127.0.0.1 --port=8000
pause
