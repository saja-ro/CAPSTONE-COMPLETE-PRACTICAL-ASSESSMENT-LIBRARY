CREATE DATABASE tablereservation_db;
USE tablereservation_db;

CREATE TABLE Customers (
    CustomerID INT NOT NULL AUTO_INCREMENT,
    FirstName VARCHAR(50) NOT NULL,
    LastName VARCHAR(50) NOT NULL,
    Phone VARCHAR(20),
    PRIMARY KEY (CustomerID)
);

CREATE TABLE RestaurantTables (
    TableID INT NOT NULL,
    TableName VARCHAR(20) NOT NULL,
    Seats INT NOT NULL,
    Area VARCHAR(30) NOT NULL,
    Status VARCHAR(20) NOT NULL,
    PRIMARY KEY (TableID),
    CHECK (Seats > 0)
);

CREATE TABLE Reservations (
    ReservationID INT NOT NULL AUTO_INCREMENT,
    CustomerID INT NOT NULL,
    TableID INT NOT NULL,
    BookingDate DATE NOT NULL,
    ReservationDate DATE NOT NULL,
    ReservationTime TIME NOT NULL,
    PartySize INT NOT NULL,
    PRIMARY KEY (ReservationID),
    FOREIGN KEY (CustomerID) REFERENCES Customers(CustomerID)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    FOREIGN KEY (TableID) REFERENCES RestaurantTables(TableID)
        ON UPDATE CASCADE ON DELETE RESTRICT
);
