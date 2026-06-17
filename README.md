# Inventory Management System

## Technology Stack

* Laravel 13
* PHP 8.x
* MySQL
* Bootstrap 5
* Laravel Sanctum

## Features

### Authentication

* Web Login
* Logout
* Protected Admin Panel
* API Authentication using Sanctum

### Category Management

* Add Category
* Edit Category
* Delete Category
* Unique Category Validation

### Product Management

* Add Product
* Edit Product
* Delete Product
* Soft Delete
* Product Image Upload
* Product Search
* Pagination
* Slug Generation
* Unique SKU Validation

### Stock Management

* Stock In
* Stock Out
* Prevent Negative Stock
* Stock Movement History

## Installation

```bash
git clone <repository-url>
cd inventory-system

composer install

cp .env.example .env

php artisan key:generate

php artisan migrate

php artisan db:seed

php artisan storage:link

php artisan serve
```

## Test Credentials

Email: [admin@example.com](mailto:admin@example.com)

Password: password

## API Authentication

### Login

POST /api/login

Request:

{
"email": "[admin@example.com](mailto:admin@example.com)",
"password": "password"
}

## Product APIs

GET /api/products

GET /api/products/{id}

POST /api/products

PUT /api/products/{id}

DELETE /api/products/{id}

## Stock APIs

POST /api/stock/in

POST /api/stock/out
