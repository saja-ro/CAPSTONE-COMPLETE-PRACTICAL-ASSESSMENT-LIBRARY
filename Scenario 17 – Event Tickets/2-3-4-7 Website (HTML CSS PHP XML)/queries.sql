USE eventtickets_db;

SELECT CustomerID, EventID, OrderDate, Quantity, LineTotal
FROM TicketOrders
ORDER BY EventID;

SELECT FirstName, LastName, Phone
FROM Customers
WHERE CustomerID = '[CustomerID]';

SELECT EventID, OrderDate, Quantity, LineTotal
FROM TicketOrders
WHERE CustomerID = '[CustomerID]'
ORDER BY OrderDate;
