-- Electric Shop E-Commerce database (tables from the ER diagram).
-- Import in phpMyAdmin, or run database/install.php.
CREATE DATABASE IF NOT EXISTS electric_shop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE electric_shop;

CREATE TABLE IF NOT EXISTS users (            -- customers & admins (other members' modules)
  user_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  phone VARCHAR(15) NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('customer','admin') NOT NULL DEFAULT 'customer',
  address VARCHAR(255) DEFAULT ''
);

CREATE TABLE IF NOT EXISTS categories (
  category_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL,
  description VARCHAR(255) DEFAULT ''
);

CREATE TABLE IF NOT EXISTS products (
  product_id INT AUTO_INCREMENT PRIMARY KEY,
  category_id INT,
  name VARCHAR(100) NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  stock_quantity INT NOT NULL DEFAULT 0,
  description TEXT,
  image VARCHAR(255) DEFAULT '',
  FOREIGN KEY (category_id) REFERENCES categories(category_id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS orders (
  order_id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  order_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  total_amount DECIMAL(10,2) NOT NULL,
  status VARCHAR(30) NOT NULL DEFAULT 'Processing',
  FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
) AUTO_INCREMENT = 1001;

CREATE TABLE IF NOT EXISTS order_items (
  order_item_id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  product_id INT NOT NULL,
  quantity INT NOT NULL,
  unit_price DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(product_id)
);

CREATE TABLE IF NOT EXISTS payments (
  payment_id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL UNIQUE,
  payment_method VARCHAR(30) NOT NULL,
  amount DECIMAL(10,2) NOT NULL,
  payment_status ENUM('Unpaid','Paid') NOT NULL DEFAULT 'Unpaid',
  payment_date DATETIME NULL,
  FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE CASCADE
);

-- ===== Delivery staff module =====
CREATE TABLE IF NOT EXISTS delivery_staff (
  staff_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  phone VARCHAR(15) NOT NULL,
  address VARCHAR(255) DEFAULT '',
  password VARCHAR(255) NOT NULL,
  photo VARCHAR(255) DEFAULT '',
  remember_token CHAR(64) DEFAULT '',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS deliveries (
  delivery_id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL UNIQUE,
  staff_id INT NULL,
  delivery_address VARCHAR(255) NOT NULL,
  area VARCHAR(50) NOT NULL,
  status ENUM('Pending','Out for Delivery','Delivered') NOT NULL DEFAULT 'Pending',
  assigned_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  delivery_date DATETIME NULL,
  FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE CASCADE,
  FOREIGN KEY (staff_id) REFERENCES delivery_staff(staff_id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS delivery_status_log (
  log_id INT AUTO_INCREMENT PRIMARY KEY,
  delivery_id INT NOT NULL,
  status VARCHAR(30) NOT NULL,
  note VARCHAR(200) DEFAULT '',
  time DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (delivery_id) REFERENCES deliveries(delivery_id) ON DELETE CASCADE
);
