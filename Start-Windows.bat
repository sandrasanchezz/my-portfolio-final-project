@echo off
setlocal
cd /d "%~dp0"
title IT 110 - Sandra Sanchez Portfolio
where php >nul 2>&1 || goto missing
php -r "exit(version_compare(PHP_VERSION,'8.4.1','>=') ? 0 : 1);" || goto missing
php -r "exit(extension_loaded('pdo_pgsql') ? 0 : 1);" || goto pgsql
if not exist .env copy .env.example .env >nul
if not exist .env goto problem
if not exist vendor\autoload.php (
    where composer >nul 2>&1 || goto missing
    echo Downloading PHP packages. Please keep this window open.
    call composer install --prefer-dist --no-interaction
    if errorlevel 1 goto problem
)
findstr /B "APP_KEY=base64:" .env >nul
if errorlevel 1 (
    findstr /X "APP_KEY=" .env >nul || goto problem
    php artisan key:generate
    if errorlevel 1 goto problem
)
php artisan config:clear || goto problem
if exist public\hot del public\hot
php artisan migrate --force || goto database
if not exist public\build\manifest.json (
    where npm >nul 2>&1 || goto node
    call npm ci
    if errorlevel 1 goto problem
    call npm run build
    if errorlevel 1 goto problem
)
if not exist .setup-postgresql (
    echo Adding the three original portfolio projects.
    php artisan db:seed
    if errorlevel 1 goto problem
    echo Ready>.setup-postgresql
)
php artisan portfolio:owner --if-missing || goto problem
echo.
echo Public portfolio   http://127.0.0.1:8000
echo Owner login        http://127.0.0.1:8000/login
echo Use the address printed by Laravel if this port is busy.
echo Keep this window open. Press Ctrl+C to stop the app.
php artisan serve
if errorlevel 1 goto problem
exit /b 0
:missing
echo Install PHP 8.4.1 or newer in the 8.4 series and Composer 2. Then reopen this file.
goto problem
:pgsql
echo Enable extension=pdo_pgsql and extension=pgsql in your active php.ini.
php --ini
echo Restart VS Code and run this file again.
goto problem
:database
echo Check that PostgreSQL is running and portfolio_db exists.
echo Check DB_USERNAME and DB_PASSWORD in .env.
goto problem
:node
echo The web files need to be built. Install Node.js 24 with npm.
:problem
echo See README.md for setup instructions. Read any error above.
pause
exit /b 1
