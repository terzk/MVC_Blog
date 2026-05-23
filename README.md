# MVC Blog Project - Pure PHP

A functional blog web application developed in pure PHP using the Model-View-Controller (MVC) architectural pattern.

## Features
- Strict MVC Architecture (Separation of logic, data, and views).
- Full CRUD operations on blog posts (Create, Read, Update, Delete).
- Secure Authentication System (Sessions, Bcrypt hashing).
- Protection against major web vulnerabilities (SQL Injections via prepared statements, XSS via htmlspecialchars, and CSRF via tokens).
- Responsive UI built with Bootstrap 5.

## Local Installation (XAMPP)
1. Clone or place this directory inside your `xampp/htdocs/` folder.
2. Open `phpMyAdmin` (http://localhost/phpmyadmin/) and create a database named `mvc_blog`.
3. Import the `schema.sql` file in the SQL tab to create the tables.
4. Run the seed script by navigating to `http://localhost/MVC_Blog/seed.php` to populate categories and create a test admin account.
5. **Delete** `seed.php` after running it for security purposes.
6. Access the application via: `http://localhost/MVC_Blog/index.php`.

## Test Credentials
- **Email:** admin@blog.com
- **Password:** secret123