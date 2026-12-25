USE workshopmanagement_db;

INSERT INTO Participants (ParticipantID, FirstName, LastName, Phone, Email) VALUES
('[ParticipantID]', '[FirstName]', '[LastName]', '[Phone]', '[Email]');

INSERT INTO Workshops (WorkshopID, WorkshopTitle, Instructor, WorkshopDate, Places) VALUES
('[WorkshopID]', '[WorkshopTitle]', '[Instructor]', '[WorkshopDate]', '[Places]');

-- One ( ... ) row per line of the CSV file. WorkshopBookings rows are added by the form.
