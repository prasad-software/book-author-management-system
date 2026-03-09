# Book & Author Management System

This project is a Laravel backend API for managing Authors and Books.

## Features
- Author CRUD
- Book CRUD
- Author hasMany Books relationship
- Request validation

## Setup Instructions

1. Clone the repository
git clone https://github.com/yourusername/book-author-management-system.git

2. Install dependencies
composer install

3. Create .env file
cp .env.example .env

4. Generate key
php artisan key:generate

5. Run migrations
php artisan migrate

6. Start server
php artisan serve
