@echo off
REM BukuKu Digital Deployment Script for Windows
REM This script automates the deployment process for the BukuKu Digital application on Windows

echo Starting BukuKu Digital deployment...

REM Check if we're in the correct directory
if not exist "artisan" (
    echo Error: Please run this script from the Laravel project root directory
    pause
    exit /b 1
)

REM Put the application in maintenance mode
echo Putting application in maintenance mode...
php artisan down

REM Pull latest changes from repository
echo Pulling latest changes from repository...
git pull origin main

REM Install/update PHP dependencies
echo Installing PHP dependencies...
composer install --optimize-autoloader --no-dev

REM Install/update Node dependencies
echo Installing Node dependencies...
npm install

REM Build frontend assets
echo Building frontend assets...
npm run build

REM Check if .env file exists
if not exist ".env" (
    echo Copying .env.example to .env...
    copy .env.example .env
    echo Please configure your .env file and then press any key to continue...
    pause
)

REM Generate application key if not exists
findstr /C:"APP_KEY=base64:" .env >nul
if errorlevel 1 (
    echo Generating application key...
    php artisan key:generate
)

REM Run database migrations
echo Running database migrations...
php artisan migrate --force

REM Create storage link
echo Creating storage link...
php artisan storage:link

REM Clear and rebuild caches
echo Optimizing application...
php artisan config:cache
php artisan route:cache
php artisan view:cache

REM Set proper file permissions (Windows equivalent)
echo Setting file permissions...
icacls storage /grant Users:(OI)(CI)F /T
icacls bootstrap/cache /grant Users:(OI)(CI)F /T

REM Take application out of maintenance mode
echo Taking application out of maintenance mode...
php artisan up

echo Deployment completed successfully!
echo Please verify the application is working correctly.
pause