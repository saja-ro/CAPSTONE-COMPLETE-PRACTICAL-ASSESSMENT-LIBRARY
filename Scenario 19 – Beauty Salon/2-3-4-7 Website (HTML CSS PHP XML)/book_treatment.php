<?php
include "connection.php";

$message = "";
$message_class = "message-error";
$show_applet = false;

if (isset($_POST["client_id"])) {
    $client_id = $_POST["client_id"];
    $treatment_id = $_POST["treatment_id"];
    $appointment_date = $_POST["appointment_date"];
    $appointment_time = $_POST["appointment_time"];
    $today = date("Y-m-d");

    $person_result = mysqli_query($conn, "SELECT * FROM Clients WHERE ClientID = '$client_id'");
    $item_result = mysqli_query($conn, "SELECT * FROM Treatments WHERE TreatmentID = '$treatment_id'");

    if ($client_id == "" || $treatment_id == "" || $appointment_date == "" || $appointment_time == "") {
        $message = "Error: please complete all fields.";
    } elseif ($appointment_date < $today) {
        $message = "Error: the date cannot be in the past.";
    } elseif (mysqli_num_rows($person_result) == 0) {
        $message = "Error: client ID $client_id does not exist.";
    } elseif (mysqli_num_rows($item_result) == 0) {
        $message = "Error: treatment ID $treatment_id does not exist.";
    } else {
        $item = mysqli_fetch_assoc($item_result);
        $check_sql = "SELECT * FROM SalonAppointments
                      WHERE TreatmentID = '$treatment_id'
                      AND AppointmentDate = '$appointment_date'
                      AND AppointmentTime = '$appointment_time'";
        $check_result = mysqli_query($conn, $check_sql);

        if (mysqli_num_rows($check_result) > 0) {
            $message = "Sorry, this time is already taken.";
            $show_applet = true;
        } else {
            $insert_sql = "INSERT INTO SalonAppointments (ClientID, TreatmentID, BookingDate, AppointmentDate, AppointmentTime)
                           VALUES ('$client_id', '$treatment_id', '$today', '$appointment_date', '$appointment_time')";

            if (mysqli_query($conn, $insert_sql)) {
                $message = "Saved. Appointment ID: " . mysqli_insert_id($conn);
                $message_class = "message-ok";
            } else {
                $message = "Error: could not save. " . mysqli_error($conn);
            }
        }
    }
} else {
    $message = "Error: please use the form on the Treatments page.";
}
?>
<!-- Page part: header, menu and footer are the same as treatments.html -->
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
        <section>
            <p class="<?php echo $message_class; ?>"><?php echo $message; ?></p>
            <p><a href="treatments.html">Back</a></p>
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
