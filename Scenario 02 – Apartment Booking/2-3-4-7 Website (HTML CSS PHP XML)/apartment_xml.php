<?php
// CHANGE: XML file name for this scenario
$file = "apartment.xml";
$xml = simplexml_load_file($file);
$message = "";

// ADD: runs when "Add" is clicked
if (isset($_POST["add"])) {

  // 1. Receive the form data
  // CHANGE: Form field names for this scenario
  $name = $_POST["name"];
  $email = $_POST["email"];
  $apartment = $_POST["apartment"];
  $start_date = $_POST["start_date"];
  $end_date = $_POST["end_date"];

  if ($name == "" || $email == "" || $apartment == ""
      || $start_date == "" || $end_date == "") {
    $message = "Please complete all fields.";
  } else {
    // 2. Add the new reservation with a unique ID
    // CHANGE: XML element names for this scenario
    $reservation = $xml->addChild("reservation");
    $reservation->addAttribute("id", uniqid());
    $reservation->name = $name;
    $reservation->email = $email;
    $reservation->apartment = $apartment;
    $reservation->start_date = $start_date;
    $reservation->end_date = $end_date;

    // 3. Save the XML file
    $xml->asXML($file);
    $message = "Reservation added successfully.";
  }
}

// DELETE: runs when "Delete" is clicked
if (isset($_POST["delete"])) {
  $id = $_POST["id"];
  $message = "Reservation ID was not found.";

  // Look at every reservation and compare the ID
  foreach ($xml->reservation as $reservation) {
    if ($reservation["id"] == $id) {
      unset($reservation[0]);
      $xml->asXML($file);
      $message = "Reservation deleted successfully.";
      break;
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Reservation Records</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<!-- CHANGE: logo image and website name -->
<header>
  <img src="logo.png" alt="Logo" width="60" height="60">
  <h1>[Apartments Name]</h1>
</header>

<!-- CHANGE: link names and the XML file name -->
<nav>
  <a href="index.html#page1">Home</a>
  <a href="index.html#page2">Reserve an Apartment</a>
  <a href="apartment_xml.php">Records</a>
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
<h2 id="add">Add Reservation</h2>
<form action="apartment_xml.php" method="POST">
  <label for="name">Name</label>
  <input type="text" id="name" name="name" required>
  <label for="email">Email</label>
  <input type="email" id="email" name="email" required>
  <label for="apartment">Apartment</label>
  <select id="apartment" name="apartment" required>
    <option value="">Choose</option>
    <option>A1 Studio</option>
    <option>B2 One Bedroom</option>
    <option>C3 Two Bedrooms</option>
  </select>
  <label for="start_date">Start Date</label>
  <input type="date" id="start_date" name="start_date" required>
  <label for="end_date">End Date</label>
  <input type="date" id="end_date" name="end_date" required>
  <button type="submit" name="add">Add</button>
</form>
</div>

<div class="box">
<!-- DELETE FORM -->
<h2 id="delete">Delete Reservation</h2>
<form action="apartment_xml.php" method="POST">
  <label for="id">Reservation ID</label>
  <input type="text" id="id" name="id" required>
  <button type="submit" name="delete" class="delete">Delete</button>
</form>
</div>
</div>

<!-- LIST: shows every reservation in the XML file -->
<h2 id="list">Reservation List</h2>
<table>
  <tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Apartment</th>
    <th>Start Date</th>
    <th>End Date</th>
  </tr>
  <?php
  // CHANGE: XML element names for this scenario
  foreach ($xml->reservation as $reservation) {
    echo "<tr>";
    echo "<td>" . $reservation["id"] . "</td>";
    echo "<td>" . $reservation->name . "</td>";
    echo "<td>" . $reservation->email . "</td>";
    echo "<td>" . $reservation->apartment . "</td>";
    echo "<td>" . $reservation->start_date . "</td>";
    echo "<td>" . $reservation->end_date . "</td>";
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
