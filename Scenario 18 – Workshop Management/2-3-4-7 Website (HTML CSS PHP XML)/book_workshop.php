<?php
include "connection.php";

$message = "";
$message_class = "message-error";
$show_applet = false;

if (isset($_POST["participant_id"])) {
    $participant_id = $_POST["participant_id"];
    $workshop_id = $_POST["workshop_id"];
    $today = date("Y-m-d");

    $person_result = mysqli_query($conn, "SELECT * FROM Participants WHERE ParticipantID = '$participant_id'");
    $item_result = mysqli_query($conn, "SELECT * FROM Workshops WHERE WorkshopID = '$workshop_id'");

    if ($participant_id == "" || $workshop_id == "") {
        $message = "Error: please complete all fields.";
    } elseif (mysqli_num_rows($person_result) == 0) {
        $message = "Error: participant ID $participant_id does not exist.";
    } elseif (mysqli_num_rows($item_result) == 0) {
        $message = "Error: workshop ID $workshop_id does not exist.";
    } else {
        $item = mysqli_fetch_assoc($item_result);
        $dup_result = mysqli_query($conn, "SELECT * FROM WorkshopBookings WHERE ParticipantID = '$participant_id' AND WorkshopID = '$workshop_id'");
        $count_result = mysqli_query($conn, "SELECT * FROM WorkshopBookings WHERE WorkshopID = '$workshop_id'");

        if (mysqli_num_rows($dup_result) > 0) {
            $message = "Error: this participant is already registered.";
        } elseif (mysqli_num_rows($count_result) >= $item["Places"]) {
            $message = "Sorry, this workshop is full.";
            $show_applet = true;
        } else {
            $insert_sql = "INSERT INTO WorkshopBookings (ParticipantID, WorkshopID, RegistrationDate)
                           VALUES ('$participant_id', '$workshop_id', '$today')";

            if (mysqli_query($conn, $insert_sql)) {
                $message = "Saved. Workshop Booking ID: " . mysqli_insert_id($conn);
                $message_class = "message-ok";
            } else {
                $message = "Error: could not save. " . mysqli_error($conn);
            }
        }
    }
} else {
    $message = "Error: please use the form on the Workshops page.";
}
?>
<!-- Page part: header, menu and footer are the same as workshops.html -->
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
        <section>
            <p class="<?php echo $message_class; ?>"><?php echo $message; ?></p>
            <p><a href="workshops.html">Back</a></p>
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
