# Products API

A Laravel-based REST API for managing products with role-based access control using Spatie Laravel Permission package.

## Features

- Product CRUD operations
- User authentication with Sanctum
- Role-based permissions: Admin, Staff, Viewer
- Permissions: products-view, products-create, products-update, products-delete

## Prerequisites

- PHP 8.1 or higher
- Composer
- PostgreSQL database

## Installation

1. **Clone the repository:**
   ```bash
   git clone <repository-url>
   cd products-api
   ```

2. **Install PHP dependencies:**
   ```bash
   composer install
   ```

3. **Environment setup:**
   - Copy the example environment file:
     ```bash
     cp .env.example .env
     ```
   - Update the `.env` file with your database credentials and other settings.

4. **Generate application key:**
   ```bash
   php artisan key:generate
   ```

5. **Run database migrations:**
   ```bash
   php artisan migrate
   ```

6. **Seed the database with roles and permissions:**
   ```bash
   php artisan db:seed
   ```
   This will create the following roles and permissions:
   - **Roles:** admin, staff, viewer
   - **Permissions:** products-view, products-create, products-update, products-delete
   - Assigns permissions to roles accordingly.

## Running the Application

Start the Laravel development server:
```bash
php artisan serve
```

The API will be available at `http://localhost:8000`.

## API Endpoints

- `GET /api/products` - List products (requires products-view permission)
- `POST /api/products` - Create product (requires products-create permission)
- `PUT /api/products/{id}` - Update product (requires products-update permission)
- `DELETE /api/products/{id}` - Delete product (requires products-delete permission)

## Authentication

Use Laravel Sanctum for API authentication. Include the Bearer token in the Authorization header for protected routes.
