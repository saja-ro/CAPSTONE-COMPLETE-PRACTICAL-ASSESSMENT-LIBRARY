CREATE DATABASE eventtickets_db;
USE eventtickets_db;

CREATE TABLE Customers (
    CustomerID INT NOT NULL AUTO_INCREMENT,
    FirstName VARCHAR(50) NOT NULL,
    LastName VARCHAR(50) NOT NULL,
    Phone VARCHAR(20),
    Email VARCHAR(100),
    PRIMARY KEY (CustomerID)
);

CREATE TABLE Events (
    EventID INT NOT NULL,
    EventName VARCHAR(100) NOT NULL,
    EventDate DATE NOT NULL,
    Venue VARCHAR(80) NOT NULL,
    TicketPrice DECIMAL(10,2) NOT NULL,
    TicketsLeft INT NOT NULL,
    PRIMARY KEY (EventID),
    CHECK (TicketPrice > 0),
    CHECK (TicketsLeft >= 0)
);
CREATE TABLE TicketOrders (
    TicketOrderID INT NOT NULL AUTO_INCREMENT,
    CustomerID INT NOT NULL,
    EventID INT NOT NULL,
    OrderDate DATE NOT NULL,
    Quantity INT NOT NULL,
    LineTotal DECIMAL(10,2) NOT NULL,
    PRIMARY KEY (TicketOrderID),
    FOREIGN KEY (CustomerID) REFERENCES Customers(CustomerID)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    FOREIGN KEY (EventID) REFERENCES Events(EventID)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CHECK (Quantity >= 1)
);
