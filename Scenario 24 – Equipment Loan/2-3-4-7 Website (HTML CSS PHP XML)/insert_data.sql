USE equipmentloan_db;

INSERT INTO Borrowers (BorrowerID, FirstName, LastName, Phone, Department) VALUES
('[BorrowerID]', '[FirstName]', '[LastName]', '[Phone]', '[Department]');

INSERT INTO Equipment (EquipmentID, EquipmentName, EquipmentType, SerialNumber, Status) VALUES
('[EquipmentID]', '[EquipmentName]', '[EquipmentType]', '[SerialNumber]', '[Status]');

-- One ( ... ) row per line of the CSV file. EquipmentLoans rows are added by the form.
