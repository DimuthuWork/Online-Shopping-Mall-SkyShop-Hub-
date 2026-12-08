# SkyShop Hub

Online shopping mall built with PHP, MySQL, HTML, CSS and JavaScript.

- **Customer:** sign up, log in, shop, cart, checkout, feedback
- **Admin:** manage users, products, orders and feedback

## Run locally (XAMPP)

1. Copy this folder into `C:\xampp\htdocs\skyshop`.
2. Start **Apache** and **MySQL** from the XAMPP Control Panel.
3. Open http://localhost/phpmyadmin, click **Import**, choose `database.sql`, click **Go**.
4. Open http://localhost/skyshop/

If your MySQL has a password, change it in `php/db_conn.php`.

## Admin login

http://localhost/skyshop/adminlogin.php

- Email: `admin@skyshop.com`
- Password: `admin123`

This default password is for local testing only. Change it before putting the site online.

## Upgrading an old `mall` database

The `cart` table now has a `user_id` column and admin passwords are hashed.
Back up the database, then drop the `cart` and `admin` tables and import `database.sql` again.
