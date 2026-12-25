USE conferenceregistrati_db;

INSERT INTO Speakers (SpeakerID, SpeakerName) VALUES
('[SpeakerID]', '[SpeakerName]');

INSERT INTO Attendees (AttendeeID, FirstName, LastName, Phone, Organisation) VALUES
('[AttendeeID]', '[FirstName]', '[LastName]', '[Phone]', '[Organisation]');

INSERT INTO Sessions (SessionID, SessionTitle, SpeakerID, SessionDate, Seats) VALUES
('[SessionID]', '[SessionTitle]', '[SpeakerID]', '[SessionDate]', '[Seats]');

-- One ( ... ) row per line of the CSV file. SessionRegistrations rows are added by the form.
