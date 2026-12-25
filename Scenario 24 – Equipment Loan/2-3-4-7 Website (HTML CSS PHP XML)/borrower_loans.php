<?php
include "connection.php";

$person_name = "";
$message = "";
$rows = array();

if (isset($_POST["return_id"])) {
    $return_id = $_POST["return_id"];
    $today = date("Y-m-d");
    $loan_result = mysqli_query($conn, "SELECT * FROM EquipmentLoans WHERE LoanID = '$return_id'");
    $loan = mysqli_fetch_assoc($loan_result);
    $item_id = $loan["EquipmentID"];
    mysqli_query($conn, "UPDATE EquipmentLoans SET ReturnDate = '$today' WHERE LoanID = '$return_id'");
    mysqli_query($conn, "UPDATE Equipment SET Status = 'Available' WHERE EquipmentID = '$item_id'");
}

if (isset($_POST["borrower_id"])) {
    $borrower_id = $_POST["borrower_id"];

    $person_result = mysqli_query($conn, "SELECT * FROM Borrowers WHERE BorrowerID = '$borrower_id'");

    if (mysqli_num_rows($person_result) == 0) {
        $message = "Error: borrower ID $borrower_id does not exist.";
    } else {
        $person = mysqli_fetch_assoc($person_result);
        $person_name = $person["FirstName"] . " " . $person["LastName"];

        $list_result = mysqli_query($conn, "SELECT * FROM EquipmentLoans WHERE BorrowerID = '$borrower_id' ORDER BY LoanDate");

        while ($row = mysqli_fetch_assoc($list_result)) {
            $item_id = $row["EquipmentID"];
            $item_result = mysqli_query($conn, "SELECT EquipmentName FROM Equipment WHERE EquipmentID = '$item_id'");
            $item = mysqli_fetch_assoc($item_result);
            $row["ItemName"] = $item["EquipmentName"];
            $rows[] = $row;
        }

        if (count($rows) == 0) {
            $message = "No records found for this borrower.";
        }
    }
}
?>
<!-- Header, menu and footer are the same as equipment.html -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>[Business name] - Equipment</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="logo">Logo</div>
        <h1>[Business name]</h1>
    </header>
    <nav>
        <a href="equipment.html">Home</a>
        <a href="equipment.html#list" class="active">Equipment</a>
        <a href="borrower_loans.php">Borrower Loans</a>
        <a href="contact.html">Rules</a>
    </nav>
    <main>
        <section>
            <h2>Loans for: <?php echo $person_name; ?></h2>
            <p class="message-error"><?php echo $message; ?></p>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Equipment</th>
                    <th>EquipmentName</th>
                    <th>Borrowed</th>
                    <th>Due</th>
                    <th>Returned</th>
                    <th>Action</th>
                </tr>
                <?php foreach ($rows as $row) { ?>
                    <tr>
                        <td><?php echo $row["LoanID"]; ?></td>
                        <td><?php echo $row["EquipmentID"]; ?></td>
                        <td><?php echo $row["ItemName"]; ?></td>
                        <td><?php echo $row["LoanDate"]; ?></td>
                        <td><?php echo $row["DueDate"]; ?></td>
                        <td><?php echo $row["ReturnDate"]; ?></td>
                        <td>
                            <?php if ($row["ReturnDate"] == "") { ?>
                                <form action="borrower_loans.php" method="POST">
                                    <input type="hidden" name="return_id" value="<?php echo $row["LoanID"]; ?>">
                                    <input type="hidden" name="borrower_id" value="<?php echo $row["BorrowerID"]; ?>">
                                    <button type="submit">Return</button>
                                </form>
                            <?php } ?>
                        </td>
                    </tr>
                <?php } ?>
            </table>
        </section>
        <div class="row">
            <div class="w50">
                <section>
                    <h2>Borrower ID</h2>
                    <form action="borrower_loans.php" method="POST">
                        <label for="borrower_id">Borrower ID</label>
                        <input type="number" id="borrower_id" name="borrower_id" min="1" required>
                        <button type="submit">Show</button>
                    </form>
                </section>
            </div>
            <div class="w50">
                <section>
                    <h2>Returns</h2>
                    <p>Press Return when the item comes back.</p>
                </section>
            </div>
        </div>
    </main>
    <footer>
        <div>Contact: [phone] | [email]</div>
        <div>
            <a href="https://www.facebook.com">Facebook</a>
            <a href="https://www.instagram.com">Instagram</a>
        </div>
    </footer>
</body>
</html>
