-- CHANGE: Database name for this scenario
CREATE DATABASE electronics_db;
USE electronics_db;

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
  quantity INT NOT NULL,
  order_date DATE NOT NULL,
  FOREIGN KEY (customer_id) REFERENCES customer(customer_id)
);

-- One registered customer for testing
INSERT INTO customer (name, email)
VALUES ('Name 1', 'name1@example.com');
