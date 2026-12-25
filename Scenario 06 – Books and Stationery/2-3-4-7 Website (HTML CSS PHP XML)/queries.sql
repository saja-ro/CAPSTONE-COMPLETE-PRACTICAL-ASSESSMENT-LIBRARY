USE booksandstationery_db;

SELECT CustomerID, ItemID, OrderDate, Quantity, LineTotal
FROM Orders
ORDER BY ItemID;

SELECT FirstName, LastName, Phone
FROM Customers
WHERE CustomerID = '[CustomerID]';

SELECT ItemID, OrderDate, Quantity, LineTotal
FROM Orders
WHERE CustomerID = '[CustomerID]'
ORDER BY OrderDate;
