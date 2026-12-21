# Electric Shop – Delivery Staff Module

Group 04 · Section BB · CSC 3215 Web Technologies, AIUB

PHP MVC module for the **Delivery Staff** role (CSC 3215 project, Group 04).

**Run:** start Apache in XAMPP and open http://localhost/web-tech-final/delivery/
**Demo login:** `staff@shop.com` / `Staff@123` (or register a new account; demo orders are assigned to it automatically)

## Features
| Feature | Where |
|---|---|
| Login / logout, "remember me" cookie | `AuthController` |
| Register (AJAX live email check) | `AuthController::register`, `checkEmail` |
| Reset forgotten password, change password | `AuthController::forgot`, `ProfileController::password` |
| Profile view/edit/delete + profile picture | `ProfileController` |
| Personal dashboard (stats) | `DashboardController` |
| View assigned orders | `DeliveryController::assigned` |
| View order details (page + AJAX quick view) | `DeliveryController::details` |
| Update delivery status Pending → Out for Delivery → Delivered (AJAX/JSON) | `DeliveryController::updateStatus` |
| Delivery history + filter by date / location (saved in a cookie) | `DeliveryController::history` |

## Stack checklist
- **MVC**: `index.php` front controller → `controllers/` → `models/` → `views/`
- **Validation**: client side (`assets/js/app.js`, `data-rules`) and server side (`core/Validator.php`)
- **AJAX + JSON**: status updates, quick view, email check (`fetch` + `Controller::json()`)
- **Cookies**: `ds_remember` (remember me, token is hashed in storage), `ds_filter` (saved filters), `ds_last_email`
- **Sessions + CSRF token** on POST actions

## Database (MySQL in XAMPP)
1. In the XAMPP Control Panel start **Apache** and **MySQL**.
2. Open http://localhost/web-tech-final/delivery/database/install.php once. It creates the `electric_shop` database, all tables and the demo account.
   (Or import `database/electric_shop.sql` in phpMyAdmin, then register an account.)
3. See the data in phpMyAdmin: http://localhost/phpmyadmin, database `electric_shop`.

Tables follow the ER diagram: users, categories, products, orders, order_items, payments, delivery_staff, deliveries, delivery_status_log.
Connection settings are in `config/config.php` (root, no password, the XAMPP default). All queries use PDO prepared statements.
