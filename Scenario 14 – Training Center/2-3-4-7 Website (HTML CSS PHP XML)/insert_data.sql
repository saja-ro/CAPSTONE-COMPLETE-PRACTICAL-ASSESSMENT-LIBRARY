USE trainingcenter_db;

INSERT INTO Trainers (TrainerID, TrainerName) VALUES
('[TrainerID]', '[TrainerName]');

INSERT INTO Trainees (TraineeID, FirstName, LastName, Phone, Email) VALUES
('[TraineeID]', '[FirstName]', '[LastName]', '[Phone]', '[Email]');

INSERT INTO TrainingCourses (TrainingCourseID, CourseName, TrainerID, StartDate, Capacity) VALUES
('[TrainingCourseID]', '[CourseName]', '[TrainerID]', '[StartDate]', '[Capacity]');

-- One ( ... ) row per line of the CSV file. Registrations rows are added by the form.
