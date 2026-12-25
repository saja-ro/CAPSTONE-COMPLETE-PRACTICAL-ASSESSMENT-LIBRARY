CREATE DATABASE equipmentloan_db;
USE equipmentloan_db;

CREATE TABLE Borrowers (
    BorrowerID INT NOT NULL AUTO_INCREMENT,
    FirstName VARCHAR(50) NOT NULL,
    LastName VARCHAR(50) NOT NULL,
    Phone VARCHAR(20),
    Department VARCHAR(60),
    PRIMARY KEY (BorrowerID)
);

CREATE TABLE Equipment (
    EquipmentID INT NOT NULL,
    EquipmentName VARCHAR(80) NOT NULL,
    EquipmentType VARCHAR(40) NOT NULL,
    SerialNumber VARCHAR(40) NOT NULL,
    Status VARCHAR(20) NOT NULL,
    PRIMARY KEY (EquipmentID)
);
CREATE TABLE EquipmentLoans (
    LoanID INT NOT NULL AUTO_INCREMENT,
    BorrowerID INT NOT NULL,
    EquipmentID INT NOT NULL,
    LoanDate DATE NOT NULL,
    DueDate DATE NOT NULL,
    ReturnDate DATE,
    PRIMARY KEY (LoanID),
    FOREIGN KEY (BorrowerID) REFERENCES Borrowers(BorrowerID)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    FOREIGN KEY (EquipmentID) REFERENCES Equipment(EquipmentID)
        ON UPDATE CASCADE ON DELETE RESTRICT
);
