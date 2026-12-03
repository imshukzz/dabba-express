# Dabba Express – Online Food Ordering System

A canteen and tiffin ordering web app built as a Semester 6 (TY) college project in 2019. Customers browse the menu, order with a prepaid wallet or cash on delivery, track and cancel orders, and raise support tickets. Admins manage the menu, users, wallet balances, orders and tickets.

**Live demo:** https://dabba-express.free.nf/

**Demo customer login:** `demo` / `demo123` (or register a new account)

## Tech stack

- PHP (7.4 or later, tested with 8.x) using mysqli
- MySQL / MariaDB
- Materialize CSS, jQuery, DataTables

## Features

**Customer**
- Register and log in
- Order from the menu, paying with the wallet (card number + CVV check) or cash on delivery
- View orders, filter them by status, and cancel them (wallet payments are refunded)
- Raise support tickets and reply to them
- Edit profile details

**Admin**
- Add, edit and hide menu items
- Manage users: role, verified flag, wallet balance, deactivation
- Update order statuses
- Answer, close and reopen tickets

## Project structure

```
onlinefood/        web root (upload this folder's contents to the host)
  includes/        DB connection, session and helpers (blocked from web access)
  routers/         form handlers (POST endpoints)
database/food.sql  schema and seed data
```

## Run locally (XAMPP)

1. Copy `onlinefood/` into `htdocs/`.
2. In phpMyAdmin, create a database named `food` and import `database/food.sql`.
3. Open `http://localhost/onlinefood/`.

The default credentials are `root` with no password on `localhost`. To use others, copy `includes/config.example.php` to `includes/config.php` and edit it.

## Deploy for free (InfinityFree)

1. Create an account at infinityfree.com and create a hosting account (you get a free subdomain).
2. Go to **Control Panel → MySQL Databases** and create a database. Note the host, username, password and database name.
3. Open **phpMyAdmin** for that database and import `database/food.sql`.
4. Copy `onlinefood/includes/config.example.php` to `config.php` and fill in the values from step 2.
5. Using the **File Manager** (or FTP), upload everything inside `onlinefood/`, including `config.php` and the `.htaccess` files, into `htdocs/`.
6. Set the admin password: in phpMyAdmin, open the `users` table and edit the row where `username` is `admin`. Type a password into the `password` field and save. The first time you log in with it, it is hashed automatically. Until you do this, nobody can log in as admin.

## Security hardening (2026 update)

The original 2019 code was updated before being published:

- All database queries that take user input now use prepared statements (no SQL injection).
- Passwords are hashed with `password_hash`. Old plain-text passwords are upgraded the next time that user logs in.
- Every form handler checks who is logged in. Customers can act only on their own orders and tickets; admin actions require an admin session.
- Order totals are calculated on the server from menu prices. Wallet payments require the card check and can't take the balance below zero.
- Session ID is regenerated on login, and cookies are `HttpOnly` and `SameSite=Lax`.
- User input is HTML-escaped before it is stored, and query-string values are escaped or cast.
- Database credentials are kept out of the code (`config.php` is git-ignored), and the `includes/` folder and directory listings are blocked.
