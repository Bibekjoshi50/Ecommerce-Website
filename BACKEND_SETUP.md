# Trends PHP + MySQL Backend

## 1. Requirements
- XAMPP (Apache + MySQL)
- PHP 8+ recommended

## 2. Put the project in XAMPP
Copy this folder into:

C:\xampp\htdocs\trends_php_backend

## 3. Start Apache and MySQL
Open XAMPP and start:
- Apache
- MySQL

## 4. Create the database
Open phpMyAdmin:

http://localhost/phpmyadmin/

Import `database.sql`.

## 5. Open the website

http://localhost/trends_php_backend/index.php

## What is connected
- Contact form -> `backend/contact.php` -> `contacts` table
- Newsletter -> `backend/newsletter.php` -> `subscribers` table
- Cart -> PHP session -> `cart.php`
- Database connection -> `backend/db.php`
- Products table -> ready for the next step

## Important
Do not open `index.php` by double-clicking it. PHP must run through Apache/XAMPP.
