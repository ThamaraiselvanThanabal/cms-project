# Post Approval System API

A Laravel 12 REST API for managing posts with a multi-role approval workflow.

## Requirements

- PHP 8.2+
- Laravel 12
- MySQL 5.7+
- Composer

## Installation

```bash
# Clone the project
cd cms

# Install dependencies
composer install

# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Create database and configure .env
# DB_DATABASE=cms
# DB_USERNAME=root
# DB_PASSWORD=

# Run migrations
php artisan migrate

# Seed test users
php artisan db:seed
```

## Test Users

Author : author@example.com : password
Manager : manager@example.com : password
Admin : admin@example.com : password

## Artisan Commands

```bash
# Run migrations
php artisan migrate

# Seed database
php artisan db:seed

# Fresh install
php artisan migrate:fresh --seed

# Clear caches
php artisan config:clear
php artisan cache:clear
php artisan route:clear
```
