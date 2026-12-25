USE medicalcenterservice_db;

INSERT INTO Departments (DepartmentID, DepartmentName) VALUES
('[DepartmentID]', '[DepartmentName]');

INSERT INTO Patients (PatientID, FirstName, LastName, Phone, Email) VALUES
('[PatientID]', '[FirstName]', '[LastName]', '[Phone]', '[Email]');

INSERT INTO Services (ServiceID, ServiceName, DepartmentID, Price, DurationMinutes) VALUES
('[ServiceID]', '[ServiceName]', '[DepartmentID]', '[Price]', '[DurationMinutes]');

-- One ( ... ) row per line of the CSV file. ServiceBookings rows are added by the form.
