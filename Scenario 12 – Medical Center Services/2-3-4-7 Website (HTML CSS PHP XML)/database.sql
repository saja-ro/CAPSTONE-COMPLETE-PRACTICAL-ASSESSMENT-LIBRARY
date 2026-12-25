CREATE DATABASE medicalcenterservice_db;
USE medicalcenterservice_db;

CREATE TABLE Departments (
    DepartmentID INT NOT NULL,
    DepartmentName VARCHAR(60) NOT NULL,
    PRIMARY KEY (DepartmentID)
);

CREATE TABLE Patients (
    PatientID INT NOT NULL AUTO_INCREMENT,
    FirstName VARCHAR(50) NOT NULL,
    LastName VARCHAR(50) NOT NULL,
    Phone VARCHAR(20),
    Email VARCHAR(100),
    PRIMARY KEY (PatientID)
);
CREATE TABLE Services (
    ServiceID INT NOT NULL,
    ServiceName VARCHAR(80) NOT NULL,
    DepartmentID INT NOT NULL,
    Price DECIMAL(10,2) NOT NULL,
    DurationMinutes INT NOT NULL,
    PRIMARY KEY (ServiceID),
    FOREIGN KEY (DepartmentID) REFERENCES Departments(DepartmentID)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CHECK (Price > 0)
);

CREATE TABLE ServiceBookings (
    ServiceBookingID INT NOT NULL AUTO_INCREMENT,
    PatientID INT NOT NULL,
    ServiceID INT NOT NULL,
    BookingDate DATE NOT NULL,
    ServiceDate DATE NOT NULL,
    ServiceTime TIME NOT NULL,
    PRIMARY KEY (ServiceBookingID),
    FOREIGN KEY (PatientID) REFERENCES Patients(PatientID)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    FOREIGN KEY (ServiceID) REFERENCES Services(ServiceID)
        ON UPDATE CASCADE ON DELETE RESTRICT
);
