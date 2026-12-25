<?php
// CHANGE XML FILE NAME HERE
$file = "data.xml";
$xml = simplexml_load_file($file);
$message = "";

// ADD RECORD HERE
if (isset($_POST["add"])) {
  if ($_POST["field1"] == "" || $_POST["field2"] == "") {
    $message = "Please complete all fields.";
  } else {
    // CHANGE RECORD NAME HERE
    $record = $xml->addChild("record");
    $record->addAttribute("id", uniqid()); // New ID
    // CHANGE FIELD NAME HERE
    $record->field1 = $_POST["field1"];
    $record->field2 = $_POST["field2"];
    $xml->asXML($file); // Save the file
    $message = "Record added.";
  }
}

// DELETE RECORD HERE
if (isset($_POST["delete"])) {
  $message = "ID was not found.";
  // CHANGE RECORD NAME HERE
  foreach ($xml->record as $record) {
    if ($record["id"] == $_POST["id"]) {
      unset($record[0]);
      $xml->asXML($file);
      $message = "Record deleted.";
      break;
    }
  }
}

// UPDATE RECORD HERE
if (isset($_POST["update"])) {
  $message = "ID was not found.";
  if ($_POST["field1"] == "" || $_POST["field2"] == "") {
    $message = "Please complete all fields.";
  } else {
    // CHANGE RECORD NAME HERE
    foreach ($xml->record as $record) {
      if ($record["id"] == $_POST["id"]) {
        // CHANGE FIELD NAME HERE
        $record->field1 = $_POST["field1"];
        $record->field2 = $_POST["field2"];
        $xml->asXML($file);
        $message = "Record updated.";
      }
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>[Website Name]</title>
</head>
<body>
<h1>[Website Name]</h1>
<p><?php echo $message; ?></p>

<!-- CHANGE FIELD NAME HERE (in all forms) -->
<h2>Add</h2>
<form action="" method="POST">
  <label>[Field 1] <input type="text" name="field1"></label>
  <label>[Field 2] <input type="text" name="field2"></label>
  <button type="submit" name="add">Add</button>
</form>

<h2>Update</h2>
<form action="" method="POST">
  <label>ID <input type="text" name="id"></label>
  <label>[New Field 1] <input type="text" name="field1"></label>
  <label>[New Field 2] <input type="text" name="field2"></label>
  <button type="submit" name="update">Update</button>
</form>

<h2>Delete</h2>
<form action="" method="POST">
  <label>ID <input type="text" name="id"></label>
  <button type="submit" name="delete">Delete</button>
</form>

<h2>List</h2>
<table border="1">
  <tr><th>ID</th><th>[Field 1]</th><th>[Field 2]</th></tr>
  <?php
  // DISPLAY ALL RECORDS HERE
  // CHANGE RECORD NAME HERE and CHANGE FIELD NAME HERE
  foreach ($xml->record as $record) {
    echo "<tr>";
    echo "<td>" . $record["id"] . "</td>";
    echo "<td>" . $record->field1 . "</td>";
    echo "<td>" . $record->field2 . "</td>";
    echo "</tr>";
  }
  ?>
</table>
</body>
</html>
