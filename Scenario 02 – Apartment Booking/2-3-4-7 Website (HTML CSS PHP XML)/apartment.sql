-- CHANGE: Database name for this scenario
CREATE DATABASE apartment_db;
USE apartment_db;

-- CHANGE: Table and column names for this scenario
CREATE TABLE tenant (
  tenant_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE reservation (
  reservation_id INT AUTO_INCREMENT PRIMARY KEY,
  tenant_id INT NOT NULL,
  apartment VARCHAR(50) NOT NULL,
  start_date DATE NOT NULL,
  end_date DATE NOT NULL,
  FOREIGN KEY (tenant_id) REFERENCES tenant(tenant_id)
);

-- One registered tenant for testing
INSERT INTO tenant (name, email)
VALUES ('Name 1', 'name1@example.com');
