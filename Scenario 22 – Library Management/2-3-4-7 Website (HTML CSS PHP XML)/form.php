<?php
// DATABASE CONNECTION
// CHANGE: Database name for this scenario
$conn = mysqli_connect("localhost", "root", "", "library_db");
mysqli_report(MYSQLI_REPORT_OFF); // Use my error message
$message = "";

// SAVE: runs when "Borrow Book" is clicked
if (isset($_POST["save"])) {

  // 1. Receive the form data
  // CHANGE: Form field names for this scenario
  $name = $_POST["name"];
  $email = $_POST["email"];
  $book = $_POST["book"];
  $loan_date = $_POST["loan_date"];
  $due_date = $_POST["due_date"];

  // 2. Find the member
  // CHANGE: Table name for this scenario
  $sql = "SELECT * FROM member
          WHERE name = '$name' AND email = '$email'";
  $result = mysqli_query($conn, $sql);
  $member = mysqli_fetch_assoc($result);

  // Check if the book is already booked
  $sql = "SELECT * FROM loan
          WHERE book = '$book'
          AND loan_date < '$due_date'
          AND due_date > '$loan_date'";
  $result = mysqli_query($conn, $sql);
  $booked = mysqli_num_rows($result);

  // 3. Check the data
  if ($name == "" || $email == "" || $book == ""
      || $loan_date == "" || $due_date == "") {
    $message = "Please complete all fields.";
  } elseif ($due_date <= $loan_date) {
    $message = "Due Date must be after Loan Date.";
  } elseif ($member == false) {
    $message = "This member is not registered.";
  } elseif ($booked > 0) {
    $message = "Sorry, this book is already booked.";
  } else {
    // 4. Save the loan
    $member_id = $member["member_id"];
    $sql = "INSERT INTO loan
            (member_id, book, loan_date, due_date)
            VALUES ('$member_id', '$book',
                    '$loan_date', '$due_date')";
    if (mysqli_query($conn, $sql)) {
      $id = mysqli_insert_id($conn);
      $message = "Book loan saved. Loan ID: " . $id;
    } else {
      $message = "Loan was not saved. Please try again.";
    }
  }
}

// CANCEL: nothing is saved
if (isset($_POST["cancel"])) {
  $message = "Loan cancelled. Nothing was saved.";
}

// DELETE: removes the loan with this ID
if (isset($_POST["delete"])) {
  $loan_id = $_POST["loan_id"];
  $sql = "DELETE FROM loan WHERE loan_id = '$loan_id'";
  mysqli_query($conn, $sql);

  if (mysqli_affected_rows($conn) == 0) {
    $message = "Loan ID was not found.";
  } else {
    $message = "Loan deleted successfully.";
  }
}

// SHOW THE MESSAGE
echo "<p>" . $message . "</p>";
echo "<a href='index.html#page2'>Back to the form</a>";
?>
