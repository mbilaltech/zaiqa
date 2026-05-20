# Zaiqa Markaz - Restaurant POS & Inventory Management System

A simple, lightweight, and mobile-friendly POS and Inventory Management System built with Laravel 12, MySQL (SQLite for dev), and Bootstrap 5.

## Features
- **Dashboard**: Real-time sales, expenses, and stock summary.
- **POS**: Mobile-friendly order creation with automatic inventory deduction.
- **Order Management**: Track orders, update status, and print Bill/KOT.
- **Inventory**: Manage raw materials and track stock transactions.
- **Menu & Recipes**: Link menu items to ingredients for automatic stock management.
- **Expense Management**: Track daily operational expenses.
- **Reports**: Sales, Expenses, Profit/Loss, and Inventory reports.
- **Settings**: Customize restaurant info, tax, and currency.
- **Printing**: Optimized thermal printer views for 58mm/80mm printers.

## Installation Steps

1. **Clone the repository**
2. **Install dependencies**
   ```bash
   composer install
   npm install && npm run build
   ```
3. **Setup environment**
   - Copy `.env.example` to `.env`
   - Create an empty file `database/database.sqlite`
   - Generate app key: `php artisan key:generate`
4. **Run migrations and seeders**
   ```bash
   php artisan migrate --seed
   ```
5. **Start the server**
   ```bash
   php artisan serve
   ```
6. **Login Credentials**
   - **Email:** admin@zaiqa.com
   - **Password:** password

## Technical Requirements
- PHP 8.2+
- SQLite (for dev) or MySQL
- Composer

## Printing Note
The Bill and KOT views are optimized for thermal printers. Use the "Print" button in the browser to send to your thermal printer.

## License
MIT
