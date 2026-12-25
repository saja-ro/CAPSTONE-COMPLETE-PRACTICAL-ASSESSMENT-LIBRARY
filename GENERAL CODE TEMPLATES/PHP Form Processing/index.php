<?php
// 1. DATABASE CONNECTION
// WRITE YOUR DATABASE USERNAME HERE
$username = "root";
// WRITE YOUR DATABASE PASSWORD HERE
$password = "";
// WRITE YOUR DATABASE NAME HERE
$database = "DATABASE_NAME";

mysqli_report(MYSQLI_REPORT_OFF); // Use my own error message
$conn = mysqli_connect("localhost", $username, $password, $database);
$message = "";

if ($conn == false) {
  die("Error: no connection to the database.");
}

// 2. POST: runs when the Save button is clicked
if (isset($_POST["save"])) {

  // WRITE YOUR FORM INPUT NAME HERE (inside the brackets)
  // CHANGE THIS TO MATCH YOUR HTML INPUT NAME
  $value1 = $_POST["INPUT_1"];
  $value2 = $_POST["INPUT_2"];
  $value3 = $_POST["INPUT_3"];

  // 3. CHECK: no field can be empty
  if ($value1 == "" || $value2 == "" || $value3 == "") {
    $message = "Please complete all fields.";
  } else {

    // 4. INSERT
    // WRITE YOUR TABLE NAME HERE (TABLE_NAME)
    // WRITE YOUR FIELD NAME HERE (FIELD_1, FIELD_2, FIELD_3)
    $sql = "INSERT INTO TABLE_NAME (FIELD_1, FIELD_2, FIELD_3)
            VALUES ('$value1', '$value2', '$value3')";

    if (mysqli_query($conn, $sql)) {
      // 5. SUCCESS MESSAGE
      $message = "Saved successfully.";
    } else {
      // 6. ERROR MESSAGE
      $message = "Error: the data was not saved.";
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>[Website Name]</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
  <h1>[Website Name]</h1>
</header>

<section>
  <h2>[Form Title]</h2>

  <!-- The PHP message appears here -->
  <p><?php echo $message; ?></p>

  <!-- action="" sends the data to this same page -->
  <form action="" method="POST">

    <!-- CHANGE: label, id and name -->
    <label for="INPUT_1">[Label 1]</label>
    <input type="text" id="INPUT_1" name="INPUT_1" required>

    <label for="INPUT_2">[Label 2]</label>
    <input type="email" id="INPUT_2" name="INPUT_2" required>

    <label for="INPUT_3">[Label 3]</label>
    <input type="date" id="INPUT_3" name="INPUT_3" required>

    <button type="submit" name="save">Save</button>
  </form>
</section>
</body>
</html>
