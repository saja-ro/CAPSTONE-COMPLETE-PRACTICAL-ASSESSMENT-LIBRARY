<?php
// CHANGE: XML file name for this scenario
$file = "hotel.xml";
$xml = simplexml_load_file($file);
$message = "";

// ADD: runs when "Add" is clicked
if (isset($_POST["add"])) {

  // 1. Receive the form data
  // CHANGE: Form field names for this scenario
  $name = $_POST["name"];
  $email = $_POST["email"];
  $room = $_POST["room"];
  $check_in = $_POST["check_in"];
  $check_out = $_POST["check_out"];

  if ($name == "" || $email == "" || $room == ""
      || $check_in == "" || $check_out == "") {
    $message = "Please complete all fields.";
  } else {
    // 2. Add the new booking with a unique ID
    // CHANGE: XML element names for this scenario
    $booking = $xml->addChild("booking");
    $booking->addAttribute("id", uniqid());
    $booking->name = $name;
    $booking->email = $email;
    $booking->room = $room;
    $booking->check_in = $check_in;
    $booking->check_out = $check_out;

    // 3. Save the XML file
    $xml->asXML($file);
    $message = "Booking added successfully.";
  }
}

// DELETE: runs when "Delete" is clicked
if (isset($_POST["delete"])) {
  $id = $_POST["id"];
  $message = "Booking ID was not found.";

  // Look at every booking and compare the ID
  foreach ($xml->booking as $booking) {
    if ($booking["id"] == $id) {
      unset($booking[0]);
      $xml->asXML($file);
      $message = "Booking deleted successfully.";
      break;
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Booking Records</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<!-- CHANGE: logo image and website name -->
<header>
  <img src="logo.png" alt="Logo" width="60" height="60">
  <h1>[Hotel Name]</h1>
</header>

<!-- CHANGE: link names and the XML file name -->
<nav>
  <a href="index.html#page1">Home</a>
  <a href="index.html#page2">Book a Room</a>
  <a href="hotel_xml.php">Records</a>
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
<h2 id="add">Add Booking</h2>
<form action="hotel_xml.php" method="POST">
  <label for="name">Name</label>
  <input type="text" id="name" name="name" required>
  <label for="email">Email</label>
  <input type="email" id="email" name="email" required>
  <label for="room">Room</label>
  <select id="room" name="room" required>
    <option value="">Choose</option>
    <option>Room 101 Single</option>
    <option>Room 102 Double</option>
    <option>Room 103 Family</option>
  </select>
  <label for="check_in">Check-in Date</label>
  <input type="date" id="check_in" name="check_in" required>
  <label for="check_out">Check-out Date</label>
  <input type="date" id="check_out" name="check_out" required>
  <button type="submit" name="add">Add</button>
</form>
</div>

<div class="box">
<!-- DELETE FORM -->
<h2 id="delete">Delete Booking</h2>
<form action="hotel_xml.php" method="POST">
  <label for="id">Booking ID</label>
  <input type="text" id="id" name="id" required>
  <button type="submit" name="delete" class="delete">Delete</button>
</form>
</div>
</div>

<!-- LIST: shows every booking in the XML file -->
<h2 id="list">Booking List</h2>
<table>
  <tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Room</th>
    <th>Check-in Date</th>
    <th>Check-out Date</th>
  </tr>
  <?php
  // CHANGE: XML element names for this scenario
  foreach ($xml->booking as $booking) {
    echo "<tr>";
    echo "<td>" . $booking["id"] . "</td>";
    echo "<td>" . $booking->name . "</td>";
    echo "<td>" . $booking->email . "</td>";
    echo "<td>" . $booking->room . "</td>";
    echo "<td>" . $booking->check_in . "</td>";
    echo "<td>" . $booking->check_out . "</td>";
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
