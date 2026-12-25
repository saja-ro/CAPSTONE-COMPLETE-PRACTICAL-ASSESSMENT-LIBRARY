<?php
include "connection.php";

$person_name = "";
$message = "";
$rows = array();

if (isset($_POST["patient_id"])) {
    $patient_id = $_POST["patient_id"];

    $person_result = mysqli_query($conn, "SELECT * FROM Patients WHERE PatientID = '$patient_id'");

    if (mysqli_num_rows($person_result) == 0) {
        $message = "Error: patient ID $patient_id does not exist.";
    } else {
        $person = mysqli_fetch_assoc($person_result);
        $person_name = $person["FirstName"] . " " . $person["LastName"];

        $list_result = mysqli_query($conn, "SELECT * FROM ServiceBookings WHERE PatientID = '$patient_id' ORDER BY ServiceDate");

        while ($row = mysqli_fetch_assoc($list_result)) {
            $item_id = $row["ServiceID"];
            $item_result = mysqli_query($conn, "SELECT ServiceName FROM Services WHERE ServiceID = '$item_id'");
            $item = mysqli_fetch_assoc($item_result);
            $row["ItemName"] = $item["ServiceName"];
            $rows[] = $row;
        }

        if (count($rows) == 0) {
            $message = "No records found for this patient.";
        }
    }
}
?>
<!-- Header, menu and footer are the same as services.html -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>[Business name] - Services</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="logo">Logo</div>
        <h1>[Business name]</h1>
    </header>
    <nav>
        <a href="services.html">Home</a>
        <a href="services.html#list" class="active">Services</a>
        <a href="service_history.php">My Services</a>
        <a href="contact.html">Contact</a>
    </nav>
    <main>
        <div class="row">
            <div class="w60">
                <section>
                    <h2>Service History</h2>
                    <p>Enter your patient ID to see booked services.</p>
                </section>
            </div>
            <div class="w40">
                <section>
                    <h2>Patient ID</h2>
                    <form action="service_history.php" method="POST">
                        <label for="patient_id">Patient ID</label>
                        <input type="number" id="patient_id" name="patient_id" min="1" required>
                        <button type="submit">Show</button>
                    </form>
                </section>
            </div>
        </div>
        <section>
            <h2>Services for: <?php echo $person_name; ?></h2>
            <p class="message-error"><?php echo $message; ?></p>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Service</th>
                    <th>ServiceName</th>
                    <th>Date</th>
                    <th>Time</th>
                </tr>
                <?php foreach ($rows as $row) { ?>
                    <tr>
                        <td><?php echo $row["ServiceBookingID"]; ?></td>
                        <td><?php echo $row["ServiceID"]; ?></td>
                        <td><?php echo $row["ItemName"]; ?></td>
                        <td><?php echo $row["ServiceDate"]; ?></td>
                        <td><?php echo $row["ServiceTime"]; ?></td>
                    </tr>
                <?php } ?>
            </table>
        </section>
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
