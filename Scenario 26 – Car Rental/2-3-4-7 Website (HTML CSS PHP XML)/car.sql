-- CHANGE: Database name for this scenario
CREATE DATABASE car_db;
USE car_db;

-- CHANGE: Table and column names for this scenario
CREATE TABLE driver (
  driver_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE rental (
  rental_id INT AUTO_INCREMENT PRIMARY KEY,
  driver_id INT NOT NULL,
  car VARCHAR(50) NOT NULL,
  pickup_date DATE NOT NULL,
  return_date DATE NOT NULL,
  FOREIGN KEY (driver_id) REFERENCES driver(driver_id)
);

-- One registered driver for testing
INSERT INTO driver (name, email)
VALUES ('Name 1', 'name1@example.com');
