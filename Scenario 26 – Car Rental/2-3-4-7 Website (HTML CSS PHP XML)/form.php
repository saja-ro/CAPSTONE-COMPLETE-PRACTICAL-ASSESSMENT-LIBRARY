<?php
// DATABASE CONNECTION
// CHANGE: Database name for this scenario
$conn = mysqli_connect("localhost", "root", "", "car_db");
mysqli_report(MYSQLI_REPORT_OFF); // Use my error message
$message = "";

// SAVE: runs when "Rent Car" is clicked
if (isset($_POST["save"])) {

  // 1. Receive the form data
  // CHANGE: Form field names for this scenario
  $name = $_POST["name"];
  $email = $_POST["email"];
  $car = $_POST["car"];
  $pickup_date = $_POST["pickup_date"];
  $return_date = $_POST["return_date"];

  // 2. Find the driver
  // CHANGE: Table name for this scenario
  $sql = "SELECT * FROM driver
          WHERE name = '$name' AND email = '$email'";
  $result = mysqli_query($conn, $sql);
  $driver = mysqli_fetch_assoc($result);

  // Check if the car is already booked
  $sql = "SELECT * FROM rental
          WHERE car = '$car'
          AND pickup_date < '$return_date'
          AND return_date > '$pickup_date'";
  $result = mysqli_query($conn, $sql);
  $booked = mysqli_num_rows($result);

  // 3. Check the data
  if ($name == "" || $email == "" || $car == ""
      || $pickup_date == "" || $return_date == "") {
    $message = "Please complete all fields.";
  } elseif ($return_date <= $pickup_date) {
    $message = "Return Date must be after Pick-up Date.";
  } elseif ($driver == false) {
    $message = "This driver is not registered.";
  } elseif ($booked > 0) {
    $message = "Sorry, this car is already booked.";
  } else {
    // 4. Save the rental
    $driver_id = $driver["driver_id"];
    $sql = "INSERT INTO rental
            (driver_id, car, pickup_date, return_date)
            VALUES ('$driver_id', '$car',
                    '$pickup_date', '$return_date')";
    if (mysqli_query($conn, $sql)) {
      $id = mysqli_insert_id($conn);
      $message = "Car rental confirmed. Rental ID: " . $id;
    } else {
      $message = "Rental was not saved. Please try again.";
    }
  }
}

// CANCEL: nothing is saved
if (isset($_POST["cancel"])) {
  $message = "Rental cancelled. Nothing was saved.";
}

// DELETE: removes the rental with this ID
if (isset($_POST["delete"])) {
  $rental_id = $_POST["rental_id"];
  $sql = "DELETE FROM rental WHERE rental_id = '$rental_id'";
  mysqli_query($conn, $sql);

  if (mysqli_affected_rows($conn) == 0) {
    $message = "Rental ID was not found.";
  } else {
    $message = "Rental deleted successfully.";
  }
}

// SHOW THE MESSAGE
echo "<p>" . $message . "</p>";
echo "<a href='index.html#page2'>Back to the form</a>";
?>
