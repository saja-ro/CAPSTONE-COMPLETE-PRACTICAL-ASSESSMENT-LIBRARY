USE medicalcenterservice_db;

SELECT PatientID, ServiceID, BookingDate, ServiceDate, ServiceTime
FROM ServiceBookings
ORDER BY ServiceID;

SELECT FirstName, LastName, Phone
FROM Patients
WHERE PatientID = '[PatientID]';

SELECT ServiceID, BookingDate, ServiceDate, ServiceTime
FROM ServiceBookings
WHERE PatientID = '[PatientID]'
ORDER BY ServiceDate;
