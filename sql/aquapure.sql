-- AquaPure database schema
-- Run this in phpMyAdmin or HeidiSQL after starting Laragon

CREATE DATABASE IF NOT EXISTS aquapure
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE aquapure;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  phone VARCHAR(20) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  litres INT NOT NULL,
  price_per_litre INT NOT NULL DEFAULT 10,
  total_ksh INT NOT NULL,
  contact VARCHAR(20) NOT NULL,
  address VARCHAR(255) NOT NULL,
  payment_method ENUM('Mpesa','Cash on Delivery','Card') NOT NULL,
  status ENUM('Pending','Out for Delivery','Delivered') NOT NULL DEFAULT 'Pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;
