-- CHANGE: Database name for this scenario
CREATE DATABASE event_db;
USE event_db;

-- CHANGE: Table and column names for this scenario
CREATE TABLE attendee (
  attendee_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE ticket (
  ticket_id INT AUTO_INCREMENT PRIMARY KEY,
  attendee_id INT NOT NULL,
  event_name VARCHAR(50) NOT NULL,
  event_date DATE NOT NULL,
  seats INT NOT NULL,
  FOREIGN KEY (attendee_id) REFERENCES attendee(attendee_id)
);

-- One registered attendee for testing
INSERT INTO attendee (name, email)
VALUES ('Name 1', 'name1@example.com');
