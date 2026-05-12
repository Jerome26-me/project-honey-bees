-- HoneyBee Co. Database Schema
CREATE DATABASE IF NOT EXISTS honeybee_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE honeybee_db;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(190) NOT NULL UNIQUE,
  contact VARCHAR(40) NOT NULL,
  password_hash VARCHAR(255) NULL,
  google_id VARCHAR(64) NULL UNIQUE,
  membership ENUM('BASIC','STANDARD','PREMIUM') NOT NULL DEFAULT 'BASIC',
  invite_code VARCHAR(16) NULL UNIQUE,
  invited_by INT NULL,
  is_verified TINYINT(1) NOT NULL DEFAULT 0,
  verify_method ENUM('EMAIL','PHONE') NULL,
  verify_code VARCHAR(10) NULL,
  verify_expires DATETIME NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  seller_id INT NULL,
  name VARCHAR(150) NOT NULL,
  description TEXT NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  image_url VARCHAR(255) NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (seller_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  product_id INT NOT NULL,
  quantity INT NOT NULL DEFAULT 1,
  subtotal DECIMAL(10,2) NOT NULL,
  discount DECIMAL(10,2) NOT NULL DEFAULT 0,
  total DECIMAL(10,2) NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS reviews (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  rating TINYINT NOT NULL,
  comment TEXT NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Sample products
INSERT INTO products (name, description, price, image_url) VALUES
('Raw Wildflower Honey 500g', 'Pure unfiltered honey harvested from wildflower meadows.', 12.00, 'assets/img/logo.png'),
('Manuka Honey 250g', 'Premium Manuka honey with high MGO rating.', 38.00, 'assets/img/logo.png'),
('Beeswax Candles (Set of 3)', 'Hand-poured pure beeswax candles, clean burning.', 18.50, 'assets/img/logo.png'),
('Royal Jelly Capsules', 'Nutrient-rich royal jelly supplement, 60 capsules.', 25.00, 'assets/img/logo.png');
