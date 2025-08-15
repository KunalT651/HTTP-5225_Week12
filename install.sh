#!/bin/bash

echo "========================================"
echo "Student Management System - Installation"
echo "========================================"
echo

echo "Installing PHP dependencies..."
composer install

echo
echo "Creating environment file..."
cp .env.example .env

echo
echo "Generating application key..."
php artisan key:generate

echo
echo "Setting up database..."
php artisan migrate

echo
echo "Seeding database with sample data..."
php artisan db:seed

echo
echo "Clearing caches..."
php artisan config:clear
php artisan route:clear
php artisan view:clear

echo
echo "========================================"
echo "Installation Complete!"
echo "========================================"
echo
echo "To start the application, run:"
echo "php artisan serve"
echo
echo "Then open: http://localhost:8000"
echo 