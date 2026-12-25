<?php
include "connection.php";

$message = "";
$message_class = "message-error";
$show_applet = false;

if (isset($_POST["customer_id"])) {
    $customer_id = $_POST["customer_id"];
    $table_id = $_POST["table_id"];
    $reservation_date = $_POST["reservation_date"];
    $reservation_time = $_POST["reservation_time"];
    $party_size = $_POST["party_size"];
    $today = date("Y-m-d");

    $person_result = mysqli_query($conn, "SELECT * FROM Customers WHERE CustomerID = '$customer_id'");
    $item_result = mysqli_query($conn, "SELECT * FROM RestaurantTables WHERE TableID = '$table_id'");

    if ($customer_id == "" || $table_id == "" || $reservation_date == "" || $reservation_time == "" || $party_size == "") {
        $message = "Error: please complete all fields.";
    } elseif ($reservation_date < $today) {
        $message = "Error: the date cannot be in the past.";
    } elseif ($party_size < 1) {
        $message = "Error: the number of people must be at least 1.";
    } elseif (mysqli_num_rows($person_result) == 0) {
        $message = "Error: customer ID $customer_id does not exist.";
    } elseif (mysqli_num_rows($item_result) == 0) {
        $message = "Error: table ID $table_id does not exist.";
    } else {
        $item = mysqli_fetch_assoc($item_result);

        if ($party_size > $item["Seats"]) {
            $message = "Error: table $table_id holds a maximum of " . $item["Seats"] . " people.";
        } else {
            $check_sql = "SELECT * FROM Reservations
                          WHERE TableID = '$table_id'
                          AND ReservationDate = '$reservation_date'
                          AND ReservationTime = '$reservation_time'";
            $check_result = mysqli_query($conn, $check_sql);

            if (mysqli_num_rows($check_result) > 0) {
                $message = "Sorry, this table is already reserved.";
                $show_applet = true;
            } else {
                $insert_sql = "INSERT INTO Reservations (CustomerID, TableID, BookingDate, ReservationDate, ReservationTime, PartySize)
                               VALUES ('$customer_id', '$table_id', '$today', '$reservation_date', '$reservation_time', '$party_size')";

                if (mysqli_query($conn, $insert_sql)) {
                    $message = "Saved. Reservation ID: " . mysqli_insert_id($conn);
                    $message_class = "message-ok";
                } else {
                    $message = "Error: could not save. " . mysqli_error($conn);
                }
            }
        }
    }
} else {
    $message = "Error: please use the form on the Reserve page.";
}
?>
<!-- Page part: header, menu and footer are the same as reserve.html -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>[Business name] - Reserve</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="logo">Logo</div>
        <h1>[Business name]</h1>
    </header>
    <nav>
        <a href="reserve.html">Home</a>
        <a href="reserve.html#list" class="active">Reserve</a>
        <a href="reservations.php">Reservations</a>
        <a href="contact.html">Contact</a>
    </nav>
    <main>
        <section>
            <p class="<?php echo $message_class; ?>"><?php echo $message; ?></p>
            <p><a href="reserve.html">Back</a></p>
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
