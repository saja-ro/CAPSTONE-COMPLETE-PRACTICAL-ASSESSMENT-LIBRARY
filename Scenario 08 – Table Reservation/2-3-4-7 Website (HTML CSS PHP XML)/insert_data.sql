USE tablereservation_db;

INSERT INTO Customers (CustomerID, FirstName, LastName, Phone) VALUES
('[CustomerID]', '[FirstName]', '[LastName]', '[Phone]');

INSERT INTO RestaurantTables (TableID, TableName, Seats, Area, Status) VALUES
('[TableID]', '[TableName]', '[Seats]', '[Area]', '[Status]');

-- One ( ... ) row per line of the CSV file. Reservations rows are added by the form.
