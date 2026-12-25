USE eventtickets_db;

INSERT INTO Customers (CustomerID, FirstName, LastName, Phone, Email) VALUES
('[CustomerID]', '[FirstName]', '[LastName]', '[Phone]', '[Email]');

INSERT INTO Events (EventID, EventName, EventDate, Venue, TicketPrice, TicketsLeft) VALUES
('[EventID]', '[EventName]', '[EventDate]', '[Venue]', '[TicketPrice]', '[TicketsLeft]');

-- One ( ... ) row per line of the CSV file. TicketOrders rows are added by the form.
