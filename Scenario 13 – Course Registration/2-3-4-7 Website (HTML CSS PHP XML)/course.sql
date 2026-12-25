-- CHANGE: Database name for this scenario
CREATE DATABASE course_db;
USE course_db;

-- CHANGE: Table and column names for this scenario
CREATE TABLE student (
  student_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE registration (
  registration_id INT AUTO_INCREMENT PRIMARY KEY,
  student_id INT NOT NULL,
  course VARCHAR(50) NOT NULL,
  FOREIGN KEY (student_id) REFERENCES student(student_id)
);

-- Three registered students for testing
INSERT INTO student (name, email)
VALUES ('Name 1', 'name1@example.com'),
       ('Name 2', 'name2@example.com'),
       ('Name 3', 'name3@example.com');
