USE booksandstationery_db;

INSERT INTO Customers (CustomerID, FirstName, LastName, Phone, Email) VALUES
('[CustomerID]', '[FirstName]', '[LastName]', '[Phone]', '[Email]');

INSERT INTO Items (ItemID, ItemName, ItemType, Price, Stock) VALUES
('[ItemID]', '[ItemName]', '[ItemType]', '[Price]', '[Stock]');

-- One ( ... ) row per line of the CSV file. Orders rows are added by the form.
