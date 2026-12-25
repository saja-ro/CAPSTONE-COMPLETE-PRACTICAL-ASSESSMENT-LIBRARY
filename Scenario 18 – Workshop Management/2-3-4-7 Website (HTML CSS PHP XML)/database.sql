CREATE DATABASE workshopmanagement_db;
USE workshopmanagement_db;

CREATE TABLE Participants (
    ParticipantID INT NOT NULL AUTO_INCREMENT,
    FirstName VARCHAR(50) NOT NULL,
    LastName VARCHAR(50) NOT NULL,
    Phone VARCHAR(20),
    Email VARCHAR(100),
    PRIMARY KEY (ParticipantID)
);
CREATE TABLE Workshops (
    WorkshopID INT NOT NULL,
    WorkshopTitle VARCHAR(100) NOT NULL,
    Instructor VARCHAR(80) NOT NULL,
    WorkshopDate DATE NOT NULL,
    Places INT NOT NULL,
    PRIMARY KEY (WorkshopID),
    CHECK (Places > 0)
);

CREATE TABLE WorkshopBookings (
    WorkshopBookingID INT NOT NULL AUTO_INCREMENT,
    ParticipantID INT NOT NULL,
    WorkshopID INT NOT NULL,
    RegistrationDate DATE NOT NULL,
    PRIMARY KEY (WorkshopBookingID),
    FOREIGN KEY (ParticipantID) REFERENCES Participants(ParticipantID)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    FOREIGN KEY (WorkshopID) REFERENCES Workshops(WorkshopID)
        ON UPDATE CASCADE ON DELETE RESTRICT
);
