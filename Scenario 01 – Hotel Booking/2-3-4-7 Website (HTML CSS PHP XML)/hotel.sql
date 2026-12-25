-- CHANGE: Database name for this scenario
CREATE DATABASE hotel_db;
USE hotel_db;

-- CHANGE: Table and column names for this scenario
CREATE TABLE guest (
  guest_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE booking (
  booking_id INT AUTO_INCREMENT PRIMARY KEY,
  guest_id INT NOT NULL,
  room VARCHAR(50) NOT NULL,
  check_in DATE NOT NULL,
  check_out DATE NOT NULL,
  FOREIGN KEY (guest_id) REFERENCES guest(guest_id)
);

-- One registered guest for testing
INSERT INTO guest (name, email)
VALUES ('Name 1', 'name1@example.com');
