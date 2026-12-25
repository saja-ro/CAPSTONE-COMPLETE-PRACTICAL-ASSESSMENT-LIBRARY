CREATE DATABASE booksandstationery_db;
USE booksandstationery_db;

CREATE TABLE Customers (
    CustomerID INT NOT NULL AUTO_INCREMENT,
    FirstName VARCHAR(50) NOT NULL,
    LastName VARCHAR(50) NOT NULL,
    Phone VARCHAR(20),
    Email VARCHAR(100),
    PRIMARY KEY (CustomerID)
);

CREATE TABLE Items (
    ItemID INT NOT NULL,
    ItemName VARCHAR(100) NOT NULL,
    ItemType VARCHAR(20) NOT NULL,
    Price DECIMAL(10,2) NOT NULL,
    Stock INT NOT NULL,
    PRIMARY KEY (ItemID),
    CHECK (Price > 0),
    CHECK (Stock >= 0)
);

CREATE TABLE Orders (
    OrderID INT NOT NULL AUTO_INCREMENT,
    CustomerID INT NOT NULL,
    ItemID INT NOT NULL,
    OrderDate DATE NOT NULL,
    Quantity INT NOT NULL,
    LineTotal DECIMAL(10,2) NOT NULL,
    PRIMARY KEY (OrderID),
    FOREIGN KEY (CustomerID) REFERENCES Customers(CustomerID)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    FOREIGN KEY (ItemID) REFERENCES Items(ItemID)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CHECK (Quantity >= 1)
);
