<?php
// CHANGE: XML file name for this scenario
$file = "clinic.xml";
$xml = simplexml_load_file($file);
$message = "";

// ADD: runs when "Add" is clicked
if (isset($_POST["add"])) {

  // 1. Receive the form data
  // CHANGE: Form field names for this scenario
  $name = $_POST["name"];
  $email = $_POST["email"];
  $service = $_POST["service"];
  $appointment_date = $_POST["appointment_date"];
  $appointment_time = $_POST["appointment_time"];

  if ($name == "" || $email == "" || $service == ""
      || $appointment_date == "" || $appointment_time == "") {
    $message = "Please complete all fields.";
  } else {
    // 2. Add the new appointment with a unique ID
    // CHANGE: XML element names for this scenario
    $appointment = $xml->addChild("appointment");
    $appointment->addAttribute("id", uniqid());
    $appointment->name = $name;
    $appointment->email = $email;
    $appointment->service = $service;
    $appointment->appointment_date = $appointment_date;
    $appointment->appointment_time = $appointment_time;

    // 3. Save the XML file
    $xml->asXML($file);
    $message = "Appointment added successfully.";
  }
}

// DELETE: runs when "Delete" is clicked
if (isset($_POST["delete"])) {
  $id = $_POST["id"];
  $message = "Appointment ID was not found.";

  // Look at every appointment and compare the ID
  foreach ($xml->appointment as $appointment) {
    if ($appointment["id"] == $id) {
      unset($appointment[0]);
      $xml->asXML($file);
      $message = "Appointment deleted successfully.";
      break;
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Appointment Records</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<!-- CHANGE: logo image and website name -->
<header>
  <img src="logo.png" alt="Logo" width="60" height="60">
  <h1>[Clinic Name]</h1>
</header>

<!-- CHANGE: link names and the XML file name -->
<nav>
  <a href="index.html#page1">Home</a>
  <a href="index.html#page2">Book an Appointment</a>
  <a href="clinic_xml.php">Records</a>
  <a href="index.html#contact">Contact</a>
</nav>

<!-- XML MENU: Add, Delete and List are on this page -->
<nav>
  <a href="#add">Add</a>
  <a href="#delete">Delete</a>
  <a href="#list">List</a>
</nav>
<section>
<!-- The PHP message appears here -->
<p class="message"><?php echo $message; ?></p>
<div class="row">
<div class="box">
<!-- ADD FORM -->
<!-- CHANGE: Form field names for this scenario -->
<h2 id="add">Add Appointment</h2>
<form action="clinic_xml.php" method="POST">
  <label for="name">Name</label>
  <input type="text" id="name" name="name" required>
  <label for="email">Email</label>
  <input type="email" id="email" name="email" required>
  <label for="service">Appointment Type</label>
  <select id="service" name="service" required>
    <option value="">Choose</option>
    <option>General Check-up</option>
    <option>Dental Check-up</option>
    <option>Eye Test</option>
  </select>
  <label for="appointment_date">Appointment Date</label>
  <input type="date" id="appointment_date"
         name="appointment_date" required>
  <label for="appointment_time">Appointment Time</label>
  <input type="time" id="appointment_time"
         name="appointment_time" required>
  <button type="submit" name="add">Add</button>
</form>
</div>

<div class="box">
<!-- DELETE FORM -->
<h2 id="delete">Delete Appointment</h2>
<form action="clinic_xml.php" method="POST">
  <label for="id">Appointment ID</label>
  <input type="text" id="id" name="id" required>
  <button type="submit" name="delete" class="delete">Delete</button>
</form>
</div>
</div>

<!-- LIST: shows every appointment in the XML file -->
<h2 id="list">Appointment List</h2>
<table>
  <tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Appointment Type</th>
    <th>Appointment Date</th>
    <th>Appointment Time</th>
  </tr>
  <?php
  // CHANGE: XML element names for this scenario
  foreach ($xml->appointment as $appointment) {
    echo "<tr>";
    echo "<td>" . $appointment["id"] . "</td>";
    echo "<td>" . $appointment->name . "</td>";
    echo "<td>" . $appointment->email . "</td>";
    echo "<td>" . $appointment->service . "</td>";
    echo "<td>" . $appointment->appointment_date . "</td>";
    echo "<td>" . $appointment->appointment_time . "</td>";
    echo "</tr>";
  }
  ?>
</table>
</section>

<!-- CHANGE: contact details and links -->
<footer id="contact">
  <a href="#">FAQs</a>
  <a href="#">Enquiry Form</a>
  <a href="#">Social Media</a>
  <p>[Phone] [Email]</p>
</footer>
</body>
</html>
