-- SkyShop Hub database
-- Import: phpMyAdmin > Import > database.sql

CREATE DATABASE IF NOT EXISTS mall CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE mall;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS admin (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  imgurl VARCHAR(255) NOT NULL,
  name VARCHAR(150) NOT NULL,
  des TEXT NOT NULL,
  price DECIMAL(10,2) NOT NULL
);

CREATE TABLE IF NOT EXISTS cart (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  product_id INT NOT NULL,
  product_name VARCHAR(150) NOT NULL,
  product_price DECIMAL(10,2) NOT NULL,
  product_qnt INT NOT NULL DEFAULT 1,
  UNIQUE KEY user_product (user_id, product_id),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  product_id INT NOT NULL,
  product_qnt INT NOT NULL,
  name VARCHAR(100) NOT NULL,
  address VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS feedback (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL,
  subject VARCHAR(200) NOT NULL,
  message TEXT NOT NULL
);

-- Default admin: admin@skyshop.com / admin123
INSERT IGNORE INTO admin (id, name, email, password) VALUES
  (1, 'Admin', 'admin@skyshop.com', '$2y$10$jwFUNkYf25ZqaFrx4bIpd.C6oYM378QbXj8eCsdXAyGUa3aLzkkne');

-- Sample products
INSERT IGNORE INTO products (id, imgurl, name, des, price) VALUES
  (1, 'product1.jpg', 'Camo T-Shirt', 'Black cotton t-shirt', 25.00),
  (2, 'product2.jpg', 'Wireless Earbuds', 'Bluetooth earbuds with charging case', 99.00),
  (3, 'product3.jpg', 'Winter Jacket', 'Hooded padded jacket', 120.00),
  (4, 'product4.jpg', 'Water Bottle', 'Steel sports bottle', 18.50),
  (5, 'product5.jpg', 'Sunglasses', 'Aviator sunglasses', 75.00),
  (6, 'product6.jpg', 'Cap', 'Black baseball cap', 22.00),
  (7, 'product7.jpg', 'Backpack', 'Everyday backpack', 55.00),
  (8, 'product8.jpg', 'Running Shoes', 'Lightweight running shoes', 140.00);
