<?php
include "connection.php";

$person_name = "";
$message = "";
$rows = array();

if (isset($_POST["participant_id"])) {
    $participant_id = $_POST["participant_id"];

    $person_result = mysqli_query($conn, "SELECT * FROM Participants WHERE ParticipantID = '$participant_id'");

    if (mysqli_num_rows($person_result) == 0) {
        $message = "Error: participant ID $participant_id does not exist.";
    } else {
        $person = mysqli_fetch_assoc($person_result);
        $person_name = $person["FirstName"] . " " . $person["LastName"];

        $list_result = mysqli_query($conn, "SELECT * FROM WorkshopBookings WHERE ParticipantID = '$participant_id' ORDER BY RegistrationDate");

        while ($row = mysqli_fetch_assoc($list_result)) {
            $item_id = $row["WorkshopID"];
            $item_result = mysqli_query($conn, "SELECT WorkshopTitle, WorkshopDate FROM Workshops WHERE WorkshopID = '$item_id'");
            $item = mysqli_fetch_assoc($item_result);
            $row["ItemName"] = $item["WorkshopTitle"];
            $row["WorkshopDate"] = $item["WorkshopDate"];
            $rows[] = $row;
        }

        if (count($rows) == 0) {
            $message = "No records found for this participant.";
        }
    }
}
?>
<!-- Header, menu and footer are the same as workshops.html -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>[Business name] - Workshops</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="logo">Logo</div>
        <h1>[Business name]</h1>
    </header>
    <nav>
        <a href="workshops.html">Home</a>
        <a href="workshops.html#list" class="active">Workshops</a>
        <a href="participant_bookings.php">My Workshops</a>
        <a href="contact.html">Contact</a>
    </nav>
    <main>
        <div class="row">
            <div class="w50">
                <section>
                    <h2>My Workshops</h2>
                    <p>Enter your participant ID.</p>
                </section>
            </div>
            <div class="w50">
                <section>
                    <h2>Participant ID</h2>
                    <form action="participant_bookings.php" method="POST">
                        <label for="participant_id">Participant ID</label>
                        <input type="number" id="participant_id" name="participant_id" min="1" required>
                        <button type="submit">Show</button>
                    </form>
                </section>
            </div>
        </div>
        <section>
            <h2>Workshops for: <?php echo $person_name; ?></h2>
            <p class="message-error"><?php echo $message; ?></p>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Workshop</th>
                    <th>WorkshopTitle</th>
                    <th>Registered</th>
                    <th>Starts</th>
                </tr>
                <?php foreach ($rows as $row) { ?>
                    <tr>
                        <td><?php echo $row["WorkshopBookingID"]; ?></td>
                        <td><?php echo $row["WorkshopID"]; ?></td>
                        <td><?php echo $row["ItemName"]; ?></td>
                        <td><?php echo $row["RegistrationDate"]; ?></td>
                        <td><?php echo $row["WorkshopDate"]; ?></td>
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
