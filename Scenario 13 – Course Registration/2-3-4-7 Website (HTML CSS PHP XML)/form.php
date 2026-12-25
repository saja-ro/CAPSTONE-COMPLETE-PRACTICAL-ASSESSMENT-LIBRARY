<?php
// DATABASE CONNECTION
// CHANGE: Database name for this scenario
$conn = mysqli_connect("localhost", "root", "", "course_db");
mysqli_report(MYSQLI_REPORT_OFF); // Use my error message
$message = "";

// SAVE: runs when "Register" is clicked
if (isset($_POST["save"])) {

  // 1. Receive the form data
  // CHANGE: Form field names for this scenario
  $name = $_POST["name"];
  $email = $_POST["email"];
  $course = $_POST["course"];

  // 2. Find the student
  // CHANGE: Table name for this scenario
  $sql = "SELECT * FROM student
          WHERE name = '$name' AND email = '$email'";
  $result = mysqli_query($conn, $sql);
  $student = mysqli_fetch_assoc($result);

  // Look for the same student in the same course
  $student_id = 0;
  if ($student != false) { $student_id = $student["student_id"]; }
  $sql = "SELECT * FROM registration
          WHERE student_id = '$student_id' AND course = '$course'";
  $result = mysqli_query($conn, $sql);
  $same = mysqli_num_rows($result);

  // Count the students in this course
  $sql = "SELECT * FROM registration WHERE course = '$course'";
  $result = mysqli_query($conn, $sql);
  $count = mysqli_num_rows($result);

  // CHANGE: the places in each course
  $places = 20;
  if ($course == "Database Basics") { $places = 15; }
  if ($course == "Java Programming") { $places = 2; }

  // 3. Check the data
  if ($name == "" || $email == "" || $course == "") {
    $message = "Please complete all fields.";
  } elseif ($student == false) {
    $message = "This student is not registered.";
  } elseif ($same > 0) {
    $message = "You are already registered for this course.";
  } elseif ($count >= $places) {
    $message = "Sorry, this course is full.";
  } else {
    // 4. Save the registration
    $student_id = $student["student_id"];
    $sql = "INSERT INTO registration
            (student_id, course)
            VALUES ('$student_id', '$course')";
    if (mysqli_query($conn, $sql)) {
      $id = mysqli_insert_id($conn);
      $message = "Course registration saved. Registration ID: " . $id;
    } else {
      $message = "Registration was not saved. Please try again.";
    }
  }
}

// CANCEL: nothing is saved
if (isset($_POST["cancel"])) {
  $message = "Registration cancelled. Nothing was saved.";
}

// DELETE: removes the registration with this ID
if (isset($_POST["delete"])) {
  $registration_id = $_POST["registration_id"];
  $sql = "DELETE FROM registration WHERE registration_id = '$registration_id'";
  mysqli_query($conn, $sql);

  if (mysqli_affected_rows($conn) == 0) {
    $message = "Registration ID was not found.";
  } else {
    $message = "Registration deleted successfully.";
  }
}

// SHOW THE MESSAGE
echo "<p>" . $message . "</p>";
echo "<a href='index.html#page2'>Back to the form</a>";
?>
