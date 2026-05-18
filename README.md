Project Title

Real Estate Management System

Project Overview

This project is a Real Estate Management System developed using Laravel.
It allows users to browse properties, view agents, contact admins, and manage property listings through an admin panel.

The application includes:

Frontend property listing system
Admin dashboard
Property management
Agent management
Contact management
Authentication and authorization
Database migrations and seeders
Technologies Used
PHP 8+
Laravel
MySQL
Bootstrap / CSS
JavaScript
Vite / NPM
Features
Frontend
Home page
Property listing
Property details page
Agent listing
Contact form
Responsive design
Admin Panel
Admin login
Add/Edit/Delete properties
Add/Edit/Delete agents
Manage contacts
Dashboard management
Installation & Setup Instructions
Step 1: Extract Project

Extract the ZIP file into your project directory.

Step 2: Install Dependencies

Open terminal inside project folder and run:

composer install
npm install
Step 3: Environment Setup

Copy .env.example file:

cp .env.example .env

Generate application key:

php artisan key:generate
Step 4: Configure Database

Update database credentials inside .env

DB_DATABASE=realestate
DB_USERNAME=root
DB_PASSWORD=
Step 5: Run Migrations
php artisan migrate

If seeders are included:

php artisan db:seed

OR

php artisan migrate --seed
Step 6: Run Frontend Assets
npm run dev
Step 7: Start Application
php artisan serve

Open in browser:

http://127.0.0.1:8000
Admin Login Details
Email: admin@example.com
Password: password

(Change according to your database/seeder data)

Project Structure
app/
routes/
resources/views/
public/
database/migrations/
database/seeders/
Dependencies
PHP Dependencies

Installed using Composer:

Laravel Framework
Faker
PHPUnit
Frontend Dependencies

Installed using NPM:

Vite
Bootstrap
Axios
Assumptions
MySQL server is running locally
PHP version 8 or higher installed
Composer installed
Node.js and NPM installed
Database Details

Database tables include:

users
properties
agents
contacts

Migrations are included inside:

database/migrations/

Seeders are included inside:

database/seeders/
Testing Instructions
Run Laravel Server
php artisan serve
Run Frontend
npm run dev
Test Features
User login
Property CRUD operations
Agent CRUD operations
Contact form submission
Frontend property browsing
Troubleshooting
Clear Cache
php artisan optimize:clear
Storage Link
php artisan storage:link
Permission Issues
chmod -R 775 storage bootstrap/cache
Submission Contents

The ZIP file contains:

Complete source code
README documentation
Database migrations
Seeders
Frontend and backend files

Author
Punith M Y

<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

-   [Simple, fast routing engine](https://laravel.com/docs/routing).
-   [Powerful dependency injection container](https://laravel.com/docs/container).
-   Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
-   Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
-   Database agnostic [schema migrations](https://laravel.com/docs/migrations).
-   [Robust background job processing](https://laravel.com/docs/queues).
-   [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

-   **[Vehikl](https://vehikl.com)**
-   **[Tighten Co.](https://tighten.co)**
-   **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
-   **[64 Robots](https://64robots.com)**
-   **[Curotec](https://www.curotec.com/services/technologies/laravel)**
-   **[DevSquad](https://devsquad.com/hire-laravel-developers)**
-   **[Redberry](https://redberry.international/laravel-development)**
-   **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
