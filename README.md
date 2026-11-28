
# StockMate - Inventory Management System

StockMate is a web-based inventory management system developed using Laravel. This application helps users manage product data, categories, suppliers, and stock transactions in a simple and organized way.

## Features

- **Authentication**: Login and logout functionality to protect application pages.
- **Dashboard**: Displays inventory summaries, including total products, categories, suppliers, total stock, and low-stock information.
- **Category Management**: Create, view, update, and delete product categories.
- **Supplier Management**: Create, view, update, and delete supplier information.
- **Product Management**: Create, view, update, and delete product data.
- **Stock Transactions**: Record incoming and outgoing stock transactions.
- **Stock Monitoring**: Automatically updates product stock based on transactions and prevents outgoing stock from exceeding available stock.
- **Form Validation**: Validates user input before saving data.

## Technologies Used

- PHP
- Laravel
- MySQL
- Bootstrap 5
- Blade Template Engine
- HTML and CSS

## Database Structure

The application uses the following main tables:

1. **users** - Stores user authentication data.
2. **categories** - Stores product category information.
3. **suppliers** - Stores supplier information.
4. **products** - Stores product details, prices, and stock quantities.
5. **stock_transactions** - Stores incoming and outgoing stock transaction records.

The products table is related to categories and suppliers, while stock transactions are related to products.

## Installation and Setup

Follow these steps to run StockMate locally.

### 1. Clone the Repository

```bash
git clone https://github.com/Harual/inventory-management-system.git
```

### 2. Open the Project Directory

```bash
cd stockmate
```

### 3. Install PHP Dependencies

```bash
composer install
```

### 4. Create Environment File

```bash
copy .env.example .env
```

Configure the database settings in the `.env` file according to your local MySQL configuration.

Example:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=stockmate_db
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Generate Application Key

```bash
php artisan key:generate
```

### 6. Run Database Migrations

Create a MySQL database named `stockmate_db`, then run:

```bash
php artisan migrate
```

### 7. Create Demo User Accounts

```bash
php artisan db:seed --class=UserSeeder
```

Demo accounts are configured in the UserSeeder file.

### 8. Run the Application

```bash
php artisan serve
```

Open the application in your browser:

```text
http://127.0.0.1:8000
```

## Security

- Authentication is required to access private application pages.
- CSRF protection is implemented in forms.
- Passwords are stored using Laravel's password hashing.
- Form validation is applied to user input.
- Environment credentials are excluded from version control.

## Project Purpose

StockMate was developed as part of a Laravel web application assignment to implement fundamental Laravel concepts, including routing, controllers, models, migrations, database relationships, Blade views, authentication, and CRUD operations.

---

**StockMate - Inventory Management System**
