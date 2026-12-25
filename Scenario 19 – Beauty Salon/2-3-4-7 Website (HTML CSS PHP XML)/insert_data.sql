USE beautysalon_db;

INSERT INTO Clients (ClientID, FirstName, LastName, Phone) VALUES
('[ClientID]', '[FirstName]', '[LastName]', '[Phone]');

INSERT INTO Treatments (TreatmentID, TreatmentName, DurationMinutes, Price) VALUES
('[TreatmentID]', '[TreatmentName]', '[DurationMinutes]', '[Price]');

-- One ( ... ) row per line of the CSV file. SalonAppointments rows are added by the form.
