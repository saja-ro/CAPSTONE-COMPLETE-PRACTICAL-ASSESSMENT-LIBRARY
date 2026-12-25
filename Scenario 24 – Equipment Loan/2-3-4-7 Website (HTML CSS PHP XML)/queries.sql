USE equipmentloan_db;

SELECT BorrowerID, EquipmentID, LoanDate, DueDate, ReturnDate
FROM EquipmentLoans
ORDER BY EquipmentID;

SELECT FirstName, LastName, Phone
FROM Borrowers
WHERE BorrowerID = '[BorrowerID]';

SELECT EquipmentID, LoanDate, DueDate, ReturnDate
FROM EquipmentLoans
WHERE BorrowerID = '[BorrowerID]'
ORDER BY LoanDate;
