-- CHANGE: Database name for this scenario
CREATE DATABASE inventory_db;
USE inventory_db;

-- CHANGE: Table and column names for this scenario
CREATE TABLE supplier (
  supplier_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  phone VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE movement (
  movement_id INT AUTO_INCREMENT PRIMARY KEY,
  supplier_id INT NOT NULL,
  product VARCHAR(50) NOT NULL,
  movement_type VARCHAR(50) NOT NULL,
  quantity INT NOT NULL,
  FOREIGN KEY (supplier_id) REFERENCES supplier(supplier_id)
);

-- CHANGE: products and stock
CREATE TABLE product (
  product_id INT AUTO_INCREMENT PRIMARY KEY,
  product_name VARCHAR(50) NOT NULL UNIQUE,
  stock INT NOT NULL
);

INSERT INTO product (product_name, stock)
VALUES ('Paper', 100), ('Pens', 50), ('Folders', 10);

-- One registered supplier for testing
INSERT INTO supplier (name, phone)
VALUES ('Name 1', '0500000001');
