-- CHANGE: Database name for this scenario
CREATE DATABASE clinic_db;
USE clinic_db;

-- CHANGE: Table and column names for this scenario
CREATE TABLE patient (
  patient_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE appointment (
  appointment_id INT AUTO_INCREMENT PRIMARY KEY,
  patient_id INT NOT NULL,
  service VARCHAR(50) NOT NULL,
  appointment_date DATE NOT NULL,
  appointment_time TIME NOT NULL,
  FOREIGN KEY (patient_id) REFERENCES patient(patient_id)
);

-- One registered patient for testing
INSERT INTO patient (name, email)
VALUES ('Name 1', 'name1@example.com');
