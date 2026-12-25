<?php
// DATABASE CONNECTION
// CHANGE: Database name for this scenario
$conn = mysqli_connect("localhost", "root", "", "event_db");
mysqli_report(MYSQLI_REPORT_OFF); // Use my error message
$message = "";

// SAVE: runs when "Book Tickets" is clicked
if (isset($_POST["save"])) {

  // 1. Receive the form data
  // CHANGE: Form field names for this scenario
  $name = $_POST["name"];
  $email = $_POST["email"];
  $event_name = $_POST["event_name"];
  $event_date = $_POST["event_date"];
  $seats = $_POST["seats"];

  // 2. Find the attendee
  // CHANGE: Table name for this scenario
  $sql = "SELECT * FROM attendee
          WHERE name = '$name' AND email = '$email'";
  $result = mysqli_query($conn, $sql);
  $attendee = mysqli_fetch_assoc($result);

  // 3. Check the data
  if ($name == "" || $email == "" || $event_name == ""
      || $event_date == "" || $seats == "") {
    $message = "Please complete all fields.";
  } elseif ($event_date < date("Y-m-d")) {
    $message = "Event Date cannot be in the past.";
  } elseif ($attendee == false) {
    $message = "This attendee is not registered.";
  } else {
    // 4. Save the ticket
    $attendee_id = $attendee["attendee_id"];
    $sql = "INSERT INTO ticket
            (attendee_id, event_name, event_date, seats)
            VALUES ('$attendee_id', '$event_name',
                    '$event_date', '$seats')";
    if (mysqli_query($conn, $sql)) {
      $id = mysqli_insert_id($conn);
      $message = "Tickets booked successfully. Ticket ID: " . $id;
    } else {
      $message = "Ticket was not saved. Please try again.";
    }
  }
}

// CANCEL: nothing is saved
if (isset($_POST["cancel"])) {
  $message = "Ticket cancelled. Nothing was saved.";
}

// DELETE: removes the ticket with this ID
if (isset($_POST["delete"])) {
  $ticket_id = $_POST["ticket_id"];
  $sql = "DELETE FROM ticket WHERE ticket_id = '$ticket_id'";
  mysqli_query($conn, $sql);

  if (mysqli_affected_rows($conn) == 0) {
    $message = "Ticket ID was not found.";
  } else {
    $message = "Ticket deleted successfully.";
  }
}

// SHOW THE MESSAGE
echo "<p>" . $message . "</p>";
echo "<a href='index.html#page2'>Back to the form</a>";
?>
