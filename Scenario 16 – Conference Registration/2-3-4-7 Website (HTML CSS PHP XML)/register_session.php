<?php
include "connection.php";

$message = "";
$message_class = "message-error";
$show_applet = false;

if (isset($_POST["attendee_id"])) {
    $attendee_id = $_POST["attendee_id"];
    $session_id = $_POST["session_id"];
    $today = date("Y-m-d");

    $person_result = mysqli_query($conn, "SELECT * FROM Attendees WHERE AttendeeID = '$attendee_id'");
    $item_result = mysqli_query($conn, "SELECT * FROM Sessions WHERE SessionID = '$session_id'");

    if ($attendee_id == "" || $session_id == "") {
        $message = "Error: please complete all fields.";
    } elseif (mysqli_num_rows($person_result) == 0) {
        $message = "Error: attendee ID $attendee_id does not exist.";
    } elseif (mysqli_num_rows($item_result) == 0) {
        $message = "Error: session ID $session_id does not exist.";
    } else {
        $item = mysqli_fetch_assoc($item_result);
        $dup_result = mysqli_query($conn, "SELECT * FROM SessionRegistrations WHERE AttendeeID = '$attendee_id' AND SessionID = '$session_id'");
        $count_result = mysqli_query($conn, "SELECT * FROM SessionRegistrations WHERE SessionID = '$session_id'");

        if (mysqli_num_rows($dup_result) > 0) {
            $message = "Error: this attendee is already registered.";
        } elseif (mysqli_num_rows($count_result) >= $item["Seats"]) {
            $message = "Sorry, this session is full.";
            $show_applet = true;
        } else {
            $insert_sql = "INSERT INTO SessionRegistrations (AttendeeID, SessionID, RegistrationDate)
                           VALUES ('$attendee_id', '$session_id', '$today')";

            if (mysqli_query($conn, $insert_sql)) {
                $message = "Saved. Session Registration ID: " . mysqli_insert_id($conn);
                $message_class = "message-ok";
            } else {
                $message = "Error: could not save. " . mysqli_error($conn);
            }
        }
    }
} else {
    $message = "Error: please use the form on the Programme page.";
}
?>
<!-- Page part: header, menu and footer are the same as programme.html -->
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
            <p class="<?php echo $message_class; ?>"><?php echo $message; ?></p>
            <p><a href="programme.html">Back</a></p>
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
