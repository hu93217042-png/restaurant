# Restaurant Management System

> A personal Laravel-based management system prototype for restaurant operations.

This project demonstrates a complete restaurant workflow covering menu items, tables, reservations, orders, customers, employees, authentication, role-based access, dashboards, and reports. It is a self-initiated portfolio project developed with support from AI-assisted tools and reviewed by the developer.

## Features

- Authentication with Admin, Manager, and Staff roles.
- Customer profiles, search, reservation history, and order history.
- Menu categories and menu-item management with availability and images.
- Table management with availability, reservation, occupancy, and maintenance states.
- Reservation creation, status tracking, filtering, and cancellation.
- POS-style order creation with cart, tax, discount, status tracking, and printable invoices.
- Employee management with roles, salary, hire date, and status.
- Dashboard reports for sales, reservations, popular dishes, and top customers.
- Responsive Bootstrap interface with ApexCharts.

## Technology Stack

Laravel 10, PHP 8.1+, MySQL, Blade, Bootstrap 5.3, Bootstrap Icons, ApexCharts, Laravel authentication, and Sanctum.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Configure the local database in `.env`. Never commit `.env`, passwords, or API keys.

## Portfolio Context

Demo accounts and sample records are for local demonstration only. This project is not presented as a commercial client delivery. The developer can explain and extend the main workflows and is continuing to strengthen testing and deployment practices.

## Author

**Hussein Munther Hussein Al-Awaini** — Junior Full-Stack Web Developer | Front-End Developer

[GitHub Profile](https://github.com/hu93217042-png)
