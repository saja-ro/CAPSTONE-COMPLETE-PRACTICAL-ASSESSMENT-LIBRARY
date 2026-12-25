CREATE DATABASE beautysalon_db;
USE beautysalon_db;

CREATE TABLE Clients (
    ClientID INT NOT NULL AUTO_INCREMENT,
    FirstName VARCHAR(50) NOT NULL,
    LastName VARCHAR(50) NOT NULL,
    Phone VARCHAR(20),
    PRIMARY KEY (ClientID)
);

CREATE TABLE Treatments (
    TreatmentID INT NOT NULL,
    TreatmentName VARCHAR(80) NOT NULL,
    DurationMinutes INT NOT NULL,
    Price DECIMAL(10,2) NOT NULL,
    PRIMARY KEY (TreatmentID),
    CHECK (Price > 0)
);
CREATE TABLE SalonAppointments (
    SalonAppointmentID INT NOT NULL AUTO_INCREMENT,
    ClientID INT NOT NULL,
    TreatmentID INT NOT NULL,
    BookingDate DATE NOT NULL,
    AppointmentDate DATE NOT NULL,
    AppointmentTime TIME NOT NULL,
    PRIMARY KEY (SalonAppointmentID),
    FOREIGN KEY (ClientID) REFERENCES Clients(ClientID)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    FOREIGN KEY (TreatmentID) REFERENCES Treatments(TreatmentID)
        ON UPDATE CASCADE ON DELETE RESTRICT
);
