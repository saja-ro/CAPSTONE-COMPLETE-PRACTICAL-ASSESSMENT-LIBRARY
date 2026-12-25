USE tablereservation_db;

SELECT CustomerID, TableID, BookingDate, ReservationDate, ReservationTime
FROM Reservations
ORDER BY TableID;

SELECT FirstName, LastName, Phone
FROM Customers
WHERE CustomerID = '[CustomerID]';

SELECT TableID, BookingDate, ReservationDate, ReservationTime
FROM Reservations
WHERE CustomerID = '[CustomerID]'
ORDER BY ReservationDate;
