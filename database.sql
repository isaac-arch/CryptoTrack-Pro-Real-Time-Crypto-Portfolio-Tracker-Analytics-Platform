CREATE DATABASE cryptotrack_pro;
USE cryptotrack_pro;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100),
  email VARCHAR(150),
  password VARCHAR(255),
  role ENUM('user','admin') DEFAULT 'user',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE portfolios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT,
  symbol VARCHAR(20),
  quantity DECIMAL(18,8),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);