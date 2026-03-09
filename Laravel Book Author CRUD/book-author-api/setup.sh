#!/bin/bash

echo "=========================================="
echo "Book & Author Management System API Setup"
echo "=========================================="
echo ""

# Check if composer is installed
if ! command -v composer &> /dev/null
then
    echo "Composer is not installed. Please install Composer first."
    echo "Visit: https://getcomposer.org/download/"
    exit 1
fi

# Check if PHP is installed
if ! command -v php &> /dev/null
then
    echo "PHP is not installed. Please install PHP 8.2 or higher."
    exit 1
fi

echo "Installing dependencies..."
composer install --no-interaction

echo ""
echo "Creating environment file..."
cp .env.example .env

echo ""
echo "Generating application key..."
php artisan key:generate

echo ""
echo "Creating SQLite database..."
touch database/database.sqlite

echo ""
echo "Running migrations..."
php artisan migrate --force

echo ""
echo "Seeding database with sample data..."
php artisan db:seed --force

echo ""
echo "=========================================="
echo "Setup completed successfully!"
echo "=========================================="
echo ""
echo "To start the development server, run:"
echo "  php artisan serve"
echo ""
echo "The API will be available at:"
echo "  http://localhost:8000"
echo ""
echo "API Endpoints:"
echo "  Authors: http://localhost:8000/api/authors"
echo "  Books:   http://localhost:8000/api/books"
echo ""
