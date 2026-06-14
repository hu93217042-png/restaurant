# 🍽️ Restaurant Management System

A professional, modern, full-featured **Restaurant Management System** built with **Laravel 10**, **Bootstrap 5**, and **ApexCharts**. Designed to help restaurant owners manage daily operations: menus, tables, reservations, orders, employees, customers, and business analytics — all from one elegant dashboard.

---

## ✨ Features

### 🔐 Authentication
- User registration, login, logout
- Forgot password / reset password flow
- Role-based access (Admin, Manager, Staff)
- Profile management & password change

### 👥 Customer Management
- Add / edit / delete / view customers
- Customer search
- Full reservation & order history per customer
- Loyalty tracking & total spend statistics

### 🍽️ Menu Management
- Categories (Appetizers, Main Courses, Drinks, Desserts, Special Offers, etc.)
- Add / edit / delete menu items with images
- Price, availability status (Available / Unavailable / Seasonal)
- Featured items, preparation time, calories, allergens

### 🪑 Table Management
- Visual floor plan with live status (Available / Reserved / Occupied / Maintenance)
- Add / edit / delete tables, capacity, location
- Quick status updates via modal

### 📅 Reservation Management
- Create / edit / cancel reservations
- Status tracking (Pending → Confirmed → Completed / Cancelled / No-show)
- Filter by date, status, customer

### 🧾 Order Management (POS-style)
- Visual point-of-sale order creation with category filters & live cart
- Automatic total / tax / discount calculation
- Order status tracking (New → Preparing → Ready → Delivered / Cancelled)
- Printable invoices

### 👔 Employee Management
- Add / edit / delete employees
- Roles: Manager, Waiter, Cashier, Chef, Host, Cleaner
- Salary, hire date, status, emergency contacts

### 📊 Reports & Analytics Dashboard
- Daily / weekly / monthly sales reports with interactive charts
- Reservation analytics by status and day
- Top customers by spend
- Most ordered dishes & menu performance
- Live dashboard widgets (revenue, orders, tables, reservations)

### 🎨 Modern UI/UX
- Fully responsive (desktop, tablet, mobile)
- Collapsible sidebar navigation
- Dark sidebar + light content theme with custom orange brand palette
- Interactive charts (ApexCharts), Bootstrap Icons, Inter font
- Clean cards, badges, status indicators, empty states

---

## 🛠️ Technology Stack

| Layer | Technology |
|---|---|
| Backend Framework | Laravel 10 (PHP 8.1+) |
| Database | MySQL |
| Frontend | Blade Templates, Bootstrap 5.3, Bootstrap Icons |
| Charts | ApexCharts |
| Fonts | Google Fonts (Inter) |
| Auth | Laravel built-in auth + Sanctum |

---

## 📋 Requirements

- PHP >= 8.1
- Composer
- MySQL >= 5.7 (or MariaDB)
- Node.js & NPM (optional, for asset compilation — CDN assets used by default)

---

## 🚀 Installation Guide

### 1. Extract the project
Unzip the project archive to your desired directory.

```bash
unzip restaurant-management-system.zip
cd restaurant-ms
```

### 2. Install PHP dependencies

```bash
composer install
```

### 3. Environment configuration

```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` and configure your database connection:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=restaurant_ms
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 4. Create the database

Create a MySQL database named `restaurant_ms` (or your chosen name):

```sql
CREATE DATABASE restaurant_ms CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 5. Run migrations and seed sample data

```bash
php artisan migrate --seed
```

This will create all tables and populate the system with:
- 3 demo user accounts (admin, manager, staff)
- 9 menu categories + 22 sample menu items
- 12 tables
- 10 sample customers
- 8 sample employees
- Sample reservations and orders

### 6. Create storage symlink (for uploaded images)

```bash
php artisan storage:link
```

### 7. Start the development server

```bash
php artisan serve
```

Visit **http://localhost:8000** in your browser.

---

## 🔑 Demo Login Credentials

| Role | Email | Password |
|---|---|---|
| Administrator | admin@restaurant.com | password |
| Manager | manager@restaurant.com | password |
| Staff | staff@restaurant.com | password |

---

## 📁 Project Structure

```
restaurant-ms/
├── app/
│   ├── Http/Controllers/      # All application controllers
│   ├── Models/                # Eloquent models (User, Customer, Order, etc.)
│   └── Providers/              # Service providers
├── database/
│   ├── migrations/             # Database schema migrations
│   └── seeders/                # Sample data seeders
├── resources/
│   └── views/
│       ├── admin/              # Dashboard, customers, menu, tables, etc.
│       ├── auth/               # Login, register, password reset
│       └── layouts/             # Master layouts (app, auth)
├── routes/
│   └── web.php                  # All application routes
├── public/                       # Public entry point & assets
└── storage/                       # Logs, uploaded files, cache
```

---

## 🗄️ Database Schema Overview

| Table | Description |
|---|---|
| `users` | System users (admin, manager, staff) |
| `customers` | Restaurant customers |
| `categories` | Menu categories |
| `menu_items` | Menu dishes with pricing & details |
| `tables` | Restaurant floor tables |
| `reservations` | Table bookings |
| `orders` | Customer orders |
| `order_items` | Items within each order |
| `employees` | Staff records |

---

## 🔒 Security Features

- CSRF protection on all forms
- Bcrypt password hashing
- Server-side form validation
- Authentication middleware on all protected routes
- Role-based authorization (admin/manager/staff)
- Secure session handling

---

## 🧩 Customization

- **Branding/Colors**: Edit CSS variables in `resources/views/layouts/app.blade.php` (`:root` section) — primary color is `#FF6B35`.
- **Currency**: Update `$` symbols throughout views, or implement a currency helper.
- **Tax Rate**: Default 10% — change in `app/Models/Order.php` (`calculateTotal()` method).

---

## 📝 License

This project is provided as a complete, ready-to-deploy restaurant management solution. Customize and use as needed for your business.

---

## 🤝 Support

For issues or questions about setup, ensure:
1. PHP version is 8.1 or higher (`php -v`)
2. All Composer dependencies installed successfully
3. `.env` database credentials are correct
4. `storage` and `bootstrap/cache` directories are writable (`chmod -R 775 storage bootstrap/cache`)

Enjoy your new Restaurant Management System! 🍽️
