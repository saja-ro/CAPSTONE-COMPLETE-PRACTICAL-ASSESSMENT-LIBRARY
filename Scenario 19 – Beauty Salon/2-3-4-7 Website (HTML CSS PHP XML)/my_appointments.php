<?php
include "connection.php";

$person_name = "";
$message = "";
$rows = array();

if (isset($_POST["client_id"])) {
    $client_id = $_POST["client_id"];

    $person_result = mysqli_query($conn, "SELECT * FROM Clients WHERE ClientID = '$client_id'");

    if (mysqli_num_rows($person_result) == 0) {
        $message = "Error: client ID $client_id does not exist.";
    } else {
        $person = mysqli_fetch_assoc($person_result);
        $person_name = $person["FirstName"] . " " . $person["LastName"];

        $list_result = mysqli_query($conn, "SELECT * FROM SalonAppointments WHERE ClientID = '$client_id' ORDER BY AppointmentDate");

        while ($row = mysqli_fetch_assoc($list_result)) {
            $item_id = $row["TreatmentID"];
            $item_result = mysqli_query($conn, "SELECT TreatmentName FROM Treatments WHERE TreatmentID = '$item_id'");
            $item = mysqli_fetch_assoc($item_result);
            $row["ItemName"] = $item["TreatmentName"];
            $rows[] = $row;
        }

        if (count($rows) == 0) {
            $message = "No records found for this client.";
        }
    }
}
?>
<!-- Header, menu and footer are the same as treatments.html -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>[Business name] - Treatments</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="logo">Logo</div>
        <h1>[Business name]</h1>
    </header>
    <nav>
        <a href="treatments.html">Home</a>
        <a href="treatments.html#list" class="active">Treatments</a>
        <a href="my_appointments.php">My Appointments</a>
        <a href="contact.html">Contact</a>
    </nav>
    <main>
        <div class="row">
            <div class="w32">
                <section>
                    <h2>My Appointments</h2>
                    <form action="my_appointments.php" method="POST">
                        <label for="client_id">Client ID</label>
                        <input type="number" id="client_id" name="client_id" min="1" required>
                        <button type="submit">Show</button>
                    </form>
                </section>
            </div>
            <div class="w68">
                <section>
                    <h2>Appointments for: <?php echo $person_name; ?></h2>
                    <p class="message-error"><?php echo $message; ?></p>
                    <table>
                        <tr>
                            <th>ID</th>
                            <th>Treatment</th>
                            <th>TreatmentName</th>
                            <th>Date</th>
                            <th>Time</th>
                        </tr>
                        <?php foreach ($rows as $row) { ?>
                            <tr>
                                <td><?php echo $row["SalonAppointmentID"]; ?></td>
                                <td><?php echo $row["TreatmentID"]; ?></td>
                                <td><?php echo $row["ItemName"]; ?></td>
                                <td><?php echo $row["AppointmentDate"]; ?></td>
                                <td><?php echo $row["AppointmentTime"]; ?></td>
                            </tr>
                        <?php } ?>
                    </table>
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
