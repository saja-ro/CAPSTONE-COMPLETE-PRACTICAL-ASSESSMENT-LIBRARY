-- CHANGE: Database name for this scenario
CREATE DATABASE clothing_db;
USE clothing_db;

-- CHANGE: Table and column names for this scenario
CREATE TABLE customer (
  customer_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE orders (
  order_id INT AUTO_INCREMENT PRIMARY KEY,
  customer_id INT NOT NULL,
  product VARCHAR(50) NOT NULL,
  size VARCHAR(50) NOT NULL,
  quantity INT NOT NULL,
  FOREIGN KEY (customer_id) REFERENCES customer(customer_id)
);

-- CHANGE: products and stock
CREATE TABLE product (
  product_id INT AUTO_INCREMENT PRIMARY KEY,
  product_name VARCHAR(50) NOT NULL UNIQUE,
  stock INT NOT NULL
);

INSERT INTO product (product_name, stock)
VALUES ('T-shirt', 20), ('Jeans', 15), ('Jacket', 5);

-- One registered customer for testing
INSERT INTO customer (name, email)
VALUES ('Name 1', 'name1@example.com');
