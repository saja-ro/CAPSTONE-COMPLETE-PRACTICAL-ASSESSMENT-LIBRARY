-- CHANGE: Database name for this scenario
CREATE DATABASE eventhall_db;
USE eventhall_db;

-- CHANGE: Table and column names for this scenario
CREATE TABLE client (
  client_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE booking (
  booking_id INT AUTO_INCREMENT PRIMARY KEY,
  client_id INT NOT NULL,
  hall VARCHAR(50) NOT NULL,
  event_date DATE NOT NULL,
  start_time TIME NOT NULL,
  guests INT NOT NULL,
  FOREIGN KEY (client_id) REFERENCES client(client_id)
);

-- One registered client for testing
INSERT INTO client (name, email)
VALUES ('Name 1', 'name1@example.com');
