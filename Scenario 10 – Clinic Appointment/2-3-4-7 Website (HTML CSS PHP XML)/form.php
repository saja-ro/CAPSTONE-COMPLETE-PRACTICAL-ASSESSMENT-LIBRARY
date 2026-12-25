<?php
// DATABASE CONNECTION
// CHANGE: Database name for this scenario
$conn = mysqli_connect("localhost", "root", "", "clinic_db");
mysqli_report(MYSQLI_REPORT_OFF); // Use my error message
$message = "";

// SAVE: runs when "Book Appointment" is clicked
if (isset($_POST["save"])) {

  // 1. Receive the form data
  // CHANGE: Form field names for this scenario
  $name = $_POST["name"];
  $email = $_POST["email"];
  $service = $_POST["service"];
  $appointment_date = $_POST["appointment_date"];
  $appointment_time = $_POST["appointment_time"];

  // 2. Find the patient
  // CHANGE: Table name for this scenario
  $sql = "SELECT * FROM patient
          WHERE name = '$name' AND email = '$email'";
  $result = mysqli_query($conn, $sql);
  $patient = mysqli_fetch_assoc($result);

  // Check if the time is already booked
  $sql = "SELECT * FROM appointment
          WHERE service = '$service'
          AND appointment_date = '$appointment_date'
          AND appointment_time = '$appointment_time'";
  $result = mysqli_query($conn, $sql);
  $booked = mysqli_num_rows($result);

  // 3. Check the data
  if ($name == "" || $email == "" || $service == ""
      || $appointment_date == "" || $appointment_time == "") {
    $message = "Please complete all fields.";
  } elseif ($appointment_date < date("Y-m-d")) {
    $message = "Appointment Date cannot be in the past.";
  } elseif ($patient == false) {
    $message = "This patient is not registered.";
  } elseif ($booked > 0) {
    $message = "Sorry, this time is already booked.";
  } else {
    // 4. Save the appointment
    $patient_id = $patient["patient_id"];
    $sql = "INSERT INTO appointment
            (patient_id, service, appointment_date, appointment_time)
            VALUES ('$patient_id', '$service',
                    '$appointment_date', '$appointment_time')";
    if (mysqli_query($conn, $sql)) {
      $id = mysqli_insert_id($conn);
      $message = "Appointment saved. Appointment ID: " . $id;
    } else {
      $message = "Appointment was not saved. Please try again.";
    }
  }
}

// CANCEL: nothing is saved
if (isset($_POST["cancel"])) {
  $message = "Appointment cancelled. Nothing was saved.";
}

// DELETE: removes the appointment with this ID
if (isset($_POST["delete"])) {
  $appointment_id = $_POST["appointment_id"];
  $sql = "DELETE FROM appointment WHERE appointment_id = '$appointment_id'";
  mysqli_query($conn, $sql);

  if (mysqli_affected_rows($conn) == 0) {
    $message = "Appointment ID was not found.";
  } else {
    $message = "Appointment deleted successfully.";
  }
}

// SHOW THE MESSAGE
echo "<p>" . $message . "</p>";
echo "<a href='index.html#page2'>Back to the form</a>";
?>
