<?php
include "connection.php";

$person_name = "";
$message = "";
$rows = array();

if (isset($_POST["attendee_id"])) {
    $attendee_id = $_POST["attendee_id"];

    $person_result = mysqli_query($conn, "SELECT * FROM Attendees WHERE AttendeeID = '$attendee_id'");

    if (mysqli_num_rows($person_result) == 0) {
        $message = "Error: attendee ID $attendee_id does not exist.";
    } else {
        $person = mysqli_fetch_assoc($person_result);
        $person_name = $person["FirstName"] . " " . $person["LastName"];

        $list_result = mysqli_query($conn, "SELECT * FROM SessionRegistrations WHERE AttendeeID = '$attendee_id' ORDER BY RegistrationDate");

        while ($row = mysqli_fetch_assoc($list_result)) {
            $item_id = $row["SessionID"];
            $item_result = mysqli_query($conn, "SELECT SessionTitle, SessionDate FROM Sessions WHERE SessionID = '$item_id'");
            $item = mysqli_fetch_assoc($item_result);
            $row["ItemName"] = $item["SessionTitle"];
            $row["SessionDate"] = $item["SessionDate"];
            $rows[] = $row;
        }

        if (count($rows) == 0) {
            $message = "No records found for this attendee.";
        }
    }
}
?>
<!-- Header, menu and footer are the same as programme.html -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>[Business name] - Programme</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="logo">Logo</div>
        <h1>[Business name]</h1>
    </header>
    <nav>
        <a href="programme.html">Home</a>
        <a href="programme.html#list" class="active">Programme</a>
        <a href="my_agenda.php">My Agenda</a>
        <a href="contact.html">Venue</a>
    </nav>
    <main>
        <section>
            <h2>My Agenda</h2>
            <form action="my_agenda.php" method="POST">
                <label for="attendee_id">Attendee ID</label>
                <input type="number" id="attendee_id" name="attendee_id" min="1" required>
                <button type="submit">Show</button>
            </form>
        </section>
        <section>
            <h2>Agenda for: <?php echo $person_name; ?></h2>
            <p class="message-error"><?php echo $message; ?></p>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Session</th>
                    <th>SessionTitle</th>
                    <th>Registered</th>
                    <th>Starts</th>
                </tr>
                <?php foreach ($rows as $row) { ?>
                    <tr>
                        <td><?php echo $row["SessionRegistrationID"]; ?></td>
                        <td><?php echo $row["SessionID"]; ?></td>
                        <td><?php echo $row["ItemName"]; ?></td>
                        <td><?php echo $row["RegistrationDate"]; ?></td>
                        <td><?php echo $row["SessionDate"]; ?></td>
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
