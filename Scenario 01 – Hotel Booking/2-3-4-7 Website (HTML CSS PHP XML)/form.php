<?php
// DATABASE CONNECTION
// CHANGE: Database name for this scenario
$conn = mysqli_connect("localhost", "root", "", "hotel_db");
mysqli_report(MYSQLI_REPORT_OFF); // Use my error message
$message = "";

// SAVE: runs when "Book Room" is clicked
if (isset($_POST["save"])) {

  // 1. Receive the form data
  // CHANGE: Form field names for this scenario
  $name = $_POST["name"];
  $email = $_POST["email"];
  $room = $_POST["room"];
  $check_in = $_POST["check_in"];
  $check_out = $_POST["check_out"];

  // 2. Find the guest
  // CHANGE: Table name for this scenario
  $sql = "SELECT * FROM guest
          WHERE name = '$name' AND email = '$email'";
  $result = mysqli_query($conn, $sql);
  $guest = mysqli_fetch_assoc($result);

  // Check if the room is already booked
  $sql = "SELECT * FROM booking
          WHERE room = '$room'
          AND check_in < '$check_out'
          AND check_out > '$check_in'";
  $result = mysqli_query($conn, $sql);
  $booked = mysqli_num_rows($result);

  // 3. Check the data
  if ($name == "" || $email == "" || $room == ""
      || $check_in == "" || $check_out == "") {
    $message = "Please complete all fields.";
  } elseif ($check_out <= $check_in) {
    $message = "Check-out Date must be after Check-in Date.";
  } elseif ($guest == false) {
    $message = "This guest is not registered.";
  } elseif ($booked > 0) {
    $message = "Sorry, this room is already booked.";
  } else {
    // 4. Save the booking
    $guest_id = $guest["guest_id"];
    $sql = "INSERT INTO booking
            (guest_id, room, check_in, check_out)
            VALUES ('$guest_id', '$room',
                    '$check_in', '$check_out')";
    if (mysqli_query($conn, $sql)) {
      $id = mysqli_insert_id($conn);
      $message = "Booking confirmed. Booking ID: " . $id;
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
