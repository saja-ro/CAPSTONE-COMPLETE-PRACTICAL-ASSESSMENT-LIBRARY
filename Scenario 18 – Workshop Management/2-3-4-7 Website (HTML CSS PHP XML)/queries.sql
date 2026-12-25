USE workshopmanagement_db;

SELECT ParticipantID, WorkshopID, RegistrationDate
FROM WorkshopBookings
ORDER BY WorkshopID;

SELECT FirstName, LastName, Phone
FROM Participants
WHERE ParticipantID = '[ParticipantID]';

SELECT WorkshopID, RegistrationDate
FROM WorkshopBookings
WHERE ParticipantID = '[ParticipantID]'
ORDER BY RegistrationDate;
