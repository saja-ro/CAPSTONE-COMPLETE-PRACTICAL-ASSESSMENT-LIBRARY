USE beautysalon_db;

SELECT ClientID, TreatmentID, BookingDate, AppointmentDate, AppointmentTime
FROM SalonAppointments
ORDER BY TreatmentID;

SELECT FirstName, LastName, Phone
FROM Clients
WHERE ClientID = '[ClientID]';

SELECT TreatmentID, BookingDate, AppointmentDate, AppointmentTime
FROM SalonAppointments
WHERE ClientID = '[ClientID]'
ORDER BY AppointmentDate;
