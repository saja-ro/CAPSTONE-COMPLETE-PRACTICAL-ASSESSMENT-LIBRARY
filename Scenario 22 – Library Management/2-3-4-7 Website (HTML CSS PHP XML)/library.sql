-- CHANGE: Database name for this scenario
CREATE DATABASE library_db;
USE library_db;

-- CHANGE: Table and column names for this scenario
CREATE TABLE member (
  member_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE loan (
  loan_id INT AUTO_INCREMENT PRIMARY KEY,
  member_id INT NOT NULL,
  book VARCHAR(50) NOT NULL,
  loan_date DATE NOT NULL,
  due_date DATE NOT NULL,
  FOREIGN KEY (member_id) REFERENCES member(member_id)
);

-- One registered member for testing
INSERT INTO member (name, email)
VALUES ('Name 1', 'name1@example.com');
