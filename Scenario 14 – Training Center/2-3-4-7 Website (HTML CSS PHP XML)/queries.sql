USE trainingcenter_db;

SELECT TraineeID, TrainingCourseID, RegistrationDate
FROM Registrations
ORDER BY TrainingCourseID;

SELECT FirstName, LastName, Phone
FROM Trainees
WHERE TraineeID = '[TraineeID]';

SELECT TrainingCourseID, RegistrationDate
FROM Registrations
WHERE TraineeID = '[TraineeID]'
ORDER BY RegistrationDate;
