-- CHANGE: Database name for this scenario
CREATE DATABASE food_db;
USE food_db;

-- CHANGE: Table and column names for this scenario
CREATE TABLE customer (
  customer_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE orders (
  order_id INT AUTO_INCREMENT PRIMARY KEY,
  customer_id INT NOT NULL,
  food_item VARCHAR(50) NOT NULL,
  quantity INT NOT NULL,
  address VARCHAR(100) NOT NULL,
  FOREIGN KEY (customer_id) REFERENCES customer(customer_id)
);

-- One registered customer for testing
INSERT INTO customer (name, email)
VALUES ('Name 1', 'name1@example.com');
