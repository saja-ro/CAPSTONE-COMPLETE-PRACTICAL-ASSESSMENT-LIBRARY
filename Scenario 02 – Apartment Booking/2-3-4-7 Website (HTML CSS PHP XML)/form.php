<?php
// DATABASE CONNECTION
// CHANGE: Database name for this scenario
$conn = mysqli_connect("localhost", "root", "", "apartment_db");
mysqli_report(MYSQLI_REPORT_OFF); // Use my error message
$message = "";

// SAVE: runs when "Reserve" is clicked
if (isset($_POST["save"])) {

  // 1. Receive the form data
  // CHANGE: Form field names for this scenario
  $name = $_POST["name"];
  $email = $_POST["email"];
  $apartment = $_POST["apartment"];
  $start_date = $_POST["start_date"];
  $end_date = $_POST["end_date"];

  // 2. Find the tenant
  // CHANGE: Table name for this scenario
  $sql = "SELECT * FROM tenant
          WHERE name = '$name' AND email = '$email'";
  $result = mysqli_query($conn, $sql);
  $tenant = mysqli_fetch_assoc($result);

  // Check if the apartment is already booked
  $sql = "SELECT * FROM reservation
          WHERE apartment = '$apartment'
          AND start_date < '$end_date'
          AND end_date > '$start_date'";
  $result = mysqli_query($conn, $sql);
  $booked = mysqli_num_rows($result);

  // 3. Check the data
  if ($name == "" || $email == "" || $apartment == ""
      || $start_date == "" || $end_date == "") {
    $message = "Please complete all fields.";
  } elseif ($end_date <= $start_date) {
    $message = "End Date must be after Start Date.";
  } elseif ($tenant == false) {
    $message = "This tenant is not registered.";
  } elseif ($booked > 0) {
    $message = "Sorry, this apartment is already booked.";
  } else {
    // 4. Save the reservation
    $tenant_id = $tenant["tenant_id"];
    $sql = "INSERT INTO reservation
            (tenant_id, apartment, start_date, end_date)
            VALUES ('$tenant_id', '$apartment',
                    '$start_date', '$end_date')";
    if (mysqli_query($conn, $sql)) {
      $id = mysqli_insert_id($conn);
      $message = "Apartment reserved. Reservation ID: " . $id;
    } else {
      $message = "Reservation was not saved. Please try again.";
    }
  }
}

// CANCEL: nothing is saved
if (isset($_POST["cancel"])) {
  $message = "Reservation cancelled. Nothing was saved.";
}

// DELETE: removes the reservation with this ID
if (isset($_POST["delete"])) {
  $reservation_id = $_POST["reservation_id"];
  $sql = "DELETE FROM reservation WHERE reservation_id = '$reservation_id'";
  mysqli_query($conn, $sql);

  if (mysqli_affected_rows($conn) == 0) {
    $message = "Reservation ID was not found.";
  } else {
    $message = "Reservation deleted successfully.";
  }
}

// SHOW THE MESSAGE
echo "<p>" . $message . "</p>";
echo "<a href='index.html#page2'>Back to the form</a>";
?>
