<?php
// DATABASE CONNECTION
// CHANGE: Database name for this scenario
$conn = mysqli_connect("localhost", "root", "", "eventhall_db");
mysqli_report(MYSQLI_REPORT_OFF); // Use my error message
$message = "";

// SAVE: runs when "Book Hall" is clicked
if (isset($_POST["save"])) {

  // 1. Receive the form data
  // CHANGE: Form field names for this scenario
  $name = $_POST["name"];
  $email = $_POST["email"];
  $hall = $_POST["hall"];
  $event_date = $_POST["event_date"];
  $start_time = $_POST["start_time"];
  $guests = $_POST["guests"];

  // 2. Find the client
  // CHANGE: Table name for this scenario
  $sql = "SELECT * FROM client
          WHERE name = '$name' AND email = '$email'";
  $result = mysqli_query($conn, $sql);
  $client = mysqli_fetch_assoc($result);

  // Look for the same hall, date and time
  $sql = "SELECT * FROM booking WHERE hall = '$hall'
          AND event_date = '$event_date'
          AND start_time = '$start_time'";
  $result = mysqli_query($conn, $sql);
  $booked = mysqli_num_rows($result);

  // CHANGE: the most guests for each hall
  $most = 100;
  if ($hall == "Hall B") { $most = 200; }
  if ($hall == "Hall C") { $most = 300; }

  // 3. Check the data
  if ($name == "" || $email == "" || $hall == ""
      || $event_date == "" || $start_time == "" || $guests == "") {
    $message = "Please complete all fields.";
  } elseif ($event_date < date("Y-m-d")) {
    $message = "Event Date cannot be in the past.";
  } elseif ($guests < 1 || $guests > $most) {
    $message = "Guests must be from 1 to " . $most . ".";
  } elseif ($client == false) {
    $message = "This client is not registered.";
  } elseif ($booked > 0) {
    $message = "Sorry, this hall is already booked at that time.";
  } else {
    // 4. Save the booking
    $client_id = $client["client_id"];
    $sql = "INSERT INTO booking
            (client_id, hall, event_date, start_time, guests)
            VALUES ('$client_id', '$hall',
                    '$event_date', '$start_time', '$guests')";
    if (mysqli_query($conn, $sql)) {
      $id = mysqli_insert_id($conn);
      $message = "Hall booked successfully. Booking ID: " . $id;
    } else {
      $message = "Booking was not saved. Please try again.";
    }
  }
}

// CANCEL: nothing is saved
if (isset($_POST["cancel"])) {
  $message = "Booking cancelled. Nothing was saved.";
}

// DELETE: removes the booking with this ID
if (isset($_POST["delete"])) {
  $booking_id = $_POST["booking_id"];
  $sql = "DELETE FROM booking WHERE booking_id = '$booking_id'";
  mysqli_query($conn, $sql);

  if (mysqli_affected_rows($conn) == 0) {
    $message = "Booking ID was not found.";
  } else {
    $message = "Booking deleted successfully.";
  }
}

// SHOW THE MESSAGE
echo "<p>" . $message . "</p>";
echo "<a href='index.html#page2'>Back to the form</a>";
?>
