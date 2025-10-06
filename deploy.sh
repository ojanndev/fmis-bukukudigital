#!/bin/bash

# BukuKu Digital Deployment Script
# This script automates the deployment process for the BukuKu Digital application

echo "Starting BukuKu Digital deployment..."

# Check if we're in the correct directory
if [ ! -f "artisan" ]; then
    echo "Error: Please run this script from the Laravel project root directory"
    exit 1
fi

# Put the application in maintenance mode
echo "Putting application in maintenance mode..."
php artisan down

# Pull latest changes from repository
echo "Pulling latest changes from repository..."
git pull origin main

# Install/update PHP dependencies
echo "Installing PHP dependencies..."
composer install --optimize-autoloader --no-dev

# Install/update Node dependencies
echo "Installing Node dependencies..."
npm install

# Build frontend assets
echo "Building frontend assets..."
npm run build

# Check if .env file exists
if [ ! -f ".env" ]; then
    echo "Copying .env.example to .env..."
    cp .env.example .env
    echo "Please configure your .env file and then press any key to continue..."
    read -n 1 -s
fi

# Generate application key if not exists
if ! grep -q "APP_KEY=base64:" .env; then
    echo "Generating application key..."
    php artisan key:generate
fi

# Run database migrations
echo "Running database migrations..."
php artisan migrate --force

# Create storage link
echo "Creating storage link..."
php artisan storage:link

# Clear and rebuild caches
echo "Optimizing application..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Set proper file permissions
echo "Setting file permissions..."
chmod -R 775 storage bootstrap/cache

# Take application out of maintenance mode
echo "Taking application out of maintenance mode..."
php artisan up

echo "Deployment completed successfully!"
echo "Please verify the application is working correctly."