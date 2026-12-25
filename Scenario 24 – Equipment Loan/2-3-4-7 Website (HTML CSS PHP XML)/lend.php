<?php
include "connection.php";

$message = "";
$message_class = "message-error";
$show_applet = false;

if (isset($_POST["borrower_id"])) {
    $borrower_id = $_POST["borrower_id"];
    $equipment_id = $_POST["equipment_id"];
    $due_date = $_POST["due_date"];
    $today = date("Y-m-d");

    $person_result = mysqli_query($conn, "SELECT * FROM Borrowers WHERE BorrowerID = '$borrower_id'");
    $item_result = mysqli_query($conn, "SELECT * FROM Equipment WHERE EquipmentID = '$equipment_id'");

    if ($borrower_id == "" || $equipment_id == "" || $due_date == "") {
        $message = "Error: please complete all fields.";
    } elseif ($due_date <= $today) {
        $message = "Error: the due date must be after today.";
    } elseif (mysqli_num_rows($person_result) == 0) {
        $message = "Error: borrower ID $borrower_id does not exist.";
    } elseif (mysqli_num_rows($item_result) == 0) {
        $message = "Error: equipment ID $equipment_id does not exist.";
    } else {
        $item = mysqli_fetch_assoc($item_result);
        if ($item["Status"] != "Available") {
            $message = "Sorry, this equipment is already on loan.";
            $show_applet = true;
        } else {
            $insert_sql = "INSERT INTO EquipmentLoans (BorrowerID, EquipmentID, LoanDate, DueDate)
                           VALUES ('$borrower_id', '$equipment_id', '$today', '$due_date')";

            if (mysqli_query($conn, $insert_sql)) {
                mysqli_query($conn, "UPDATE Equipment SET Status = 'On loan' WHERE EquipmentID = '$equipment_id'");
                $message = "Saved. Loan ID: " . mysqli_insert_id($conn);
                $message_class = "message-ok";
            } else {
                $message = "Error: could not save. " . mysqli_error($conn);
            }
        }
    }
} else {
    $message = "Error: please use the form on the Equipment page.";
}
?>
<!-- Page part: header, menu and footer are the same as equipment.html -->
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
            <p class="<?php echo $message_class; ?>"><?php echo $message; ?></p>
            <p><a href="equipment.html">Back</a></p>
        </section>
        <?php if ($show_applet) { ?>
            <!-- Java Applet message (JDK 8 appletviewer only) -->
            <applet code="MessageApplet.class" archive="MessageApplet.jar" width="600" height="100"></applet>
        <?php } ?>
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
