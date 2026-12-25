USE conferenceregistrati_db;

SELECT AttendeeID, SessionID, RegistrationDate
FROM SessionRegistrations
ORDER BY SessionID;

SELECT FirstName, LastName, Phone
FROM Attendees
WHERE AttendeeID = '[AttendeeID]';

SELECT SessionID, RegistrationDate
FROM SessionRegistrations
WHERE AttendeeID = '[AttendeeID]'
ORDER BY RegistrationDate;
