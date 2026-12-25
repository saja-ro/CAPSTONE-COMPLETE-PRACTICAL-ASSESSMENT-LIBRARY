CREATE DATABASE conferenceregistrati_db;
USE conferenceregistrati_db;

CREATE TABLE Speakers (
    SpeakerID INT NOT NULL,
    SpeakerName VARCHAR(60) NOT NULL,
    PRIMARY KEY (SpeakerID)
);

CREATE TABLE Attendees (
    AttendeeID INT NOT NULL AUTO_INCREMENT,
    FirstName VARCHAR(50) NOT NULL,
    LastName VARCHAR(50) NOT NULL,
    Phone VARCHAR(20),
    Organisation VARCHAR(100),
    PRIMARY KEY (AttendeeID)
);
CREATE TABLE Sessions (
    SessionID INT NOT NULL,
    SessionTitle VARCHAR(120) NOT NULL,
    SpeakerID INT NOT NULL,
    SessionDate DATE NOT NULL,
    Seats INT NOT NULL,
    PRIMARY KEY (SessionID),
    FOREIGN KEY (SpeakerID) REFERENCES Speakers(SpeakerID)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CHECK (Seats > 0)
);

CREATE TABLE SessionRegistrations (
    SessionRegistrationID INT NOT NULL AUTO_INCREMENT,
    AttendeeID INT NOT NULL,
    SessionID INT NOT NULL,
    RegistrationDate DATE NOT NULL,
    PRIMARY KEY (SessionRegistrationID),
    FOREIGN KEY (AttendeeID) REFERENCES Attendees(AttendeeID)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    FOREIGN KEY (SessionID) REFERENCES Sessions(SessionID)
        ON UPDATE CASCADE ON DELETE RESTRICT
);
