CREATE DATABASE trainingcenter_db;
USE trainingcenter_db;

CREATE TABLE Trainers (
    TrainerID INT NOT NULL,
    TrainerName VARCHAR(60) NOT NULL,
    PRIMARY KEY (TrainerID)
);

CREATE TABLE Trainees (
    TraineeID INT NOT NULL AUTO_INCREMENT,
    FirstName VARCHAR(50) NOT NULL,
    LastName VARCHAR(50) NOT NULL,
    Phone VARCHAR(20),
    Email VARCHAR(100),
    PRIMARY KEY (TraineeID)
);
CREATE TABLE TrainingCourses (
    TrainingCourseID INT NOT NULL,
    CourseName VARCHAR(100) NOT NULL,
    TrainerID INT NOT NULL,
    StartDate DATE NOT NULL,
    Capacity INT NOT NULL,
    PRIMARY KEY (TrainingCourseID),
    FOREIGN KEY (TrainerID) REFERENCES Trainers(TrainerID)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CHECK (Capacity > 0)
);

CREATE TABLE Registrations (
    RegistrationID INT NOT NULL AUTO_INCREMENT,
    TraineeID INT NOT NULL,
    TrainingCourseID INT NOT NULL,
    RegistrationDate DATE NOT NULL,
    PRIMARY KEY (RegistrationID),
    FOREIGN KEY (TraineeID) REFERENCES Trainees(TraineeID)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    FOREIGN KEY (TrainingCourseID) REFERENCES TrainingCourses(TrainingCourseID)
        ON UPDATE CASCADE ON DELETE RESTRICT
);
