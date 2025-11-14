CREATE DATABASE IF NOT EXISTS ecommerce CHARACTER SET utf8mb4;
USE ecommerce;

CREATE TABLE products (
  product_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  description TEXT,
  price DECIMAL(10,2) NOT NULL
);

INSERT INTO products (name, description, price) VALUES
('T-shirt IPSSI', 'T-shirt noir 100% coton', 19.90),
('Mug PHP', 'Mug blanc imprimé PHP', 12.50),
('Sticker React', 'Autocollant pour laptop', 3.00);