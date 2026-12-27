CREATE DATABASE IF NOT EXISTS college_lostfound
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE college_lost_found;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  phone VARCHAR(30) DEFAULT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('user','admin') NOT NULL DEFAULT 'user',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  tracking_code VARCHAR(40) NOT NULL UNIQUE,
  report_type ENUM('lost','found') NOT NULL,
  item_name VARCHAR(150) NOT NULL,
  category VARCHAR(100) NOT NULL,
  location VARCHAR(180) NOT NULL,
  description TEXT,
  contact VARCHAR(150) NOT NULL,
  item_date DATE NOT NULL,
  image VARCHAR(255) DEFAULT NULL,
  status ENUM('searching','found','contacted','returned') NOT NULL DEFAULT 'searching',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_items_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  INDEX idx_items_status (status),
  INDEX idx_items_type (report_type),
  INDEX idx_items_created (created_at)
) ENGINE=InnoDB;
