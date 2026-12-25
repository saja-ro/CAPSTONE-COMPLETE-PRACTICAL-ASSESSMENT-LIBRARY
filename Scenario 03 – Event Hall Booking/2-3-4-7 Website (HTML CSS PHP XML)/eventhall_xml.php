<?php
// CHANGE: XML file name for this scenario
$file = "eventhall.xml";
$xml = simplexml_load_file($file);
$message = "";

// ADD: runs when "Add" is clicked
if (isset($_POST["add"])) {

  // 1. Receive the form data
  // CHANGE: Form field names for this scenario
  $name = $_POST["name"];
  $email = $_POST["email"];
  $hall = $_POST["hall"];
  $event_date = $_POST["event_date"];
  $start_time = $_POST["start_time"];
  $guests = $_POST["guests"];

  if ($name == "" || $email == "" || $hall == ""
      || $event_date == "" || $start_time == "" || $guests == "") {
    $message = "Please complete all fields.";
  } else {
    // 2. Add the new booking with a unique ID
    // CHANGE: XML element names for this scenario
    $booking = $xml->addChild("booking");
    $booking->addAttribute("id", uniqid());
    $booking->name = $name;
    $booking->email = $email;
    $booking->hall = $hall;
    $booking->event_date = $event_date;
    $booking->start_time = $start_time;
    $booking->guests = $guests;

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
  <h1>[Events Venue Name]</h1>
</header>

<!-- CHANGE: link names and the XML file name -->
<nav>
  <a href="index.html#page1">Home</a>
  <a href="index.html#page2">Book a Hall</a>
  <a href="eventhall_xml.php">Records</a>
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
<form action="eventhall_xml.php" method="POST">
  <label for="name">Name</label>
  <input type="text" id="name" name="name" required>
  <label for="email">Email</label>
  <input type="email" id="email" name="email" required>
  <label for="hall">Hall</label>
  <select id="hall" name="hall" required>
    <option value="">Choose</option>
    <option>Hall A</option>
    <option>Hall B</option>
    <option>Hall C</option>
  </select>
  <label for="event_date">Event Date</label>
  <input type="date" id="event_date" name="event_date" required>
  <label for="start_time">Start Time</label>
  <input type="time" id="start_time" name="start_time" required>
  <label for="guests">Guests</label>
  <input type="number" id="guests" name="guests"
         min="1" required>
  <button type="submit" name="add">Add</button>
</form>
</div>

<div class="box">
<!-- DELETE FORM -->
<h2 id="delete">Delete Booking</h2>
<form action="eventhall_xml.php" method="POST">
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
    <th>Hall</th>
    <th>Event Date</th>
    <th>Start Time</th>
    <th>Guests</th>
  </tr>
  <?php
  // CHANGE: XML element names for this scenario
  foreach ($xml->booking as $booking) {
    echo "<tr>";
    echo "<td>" . $booking["id"] . "</td>";
    echo "<td>" . $booking->name . "</td>";
    echo "<td>" . $booking->email . "</td>";
    echo "<td>" . $booking->hall . "</td>";
    echo "<td>" . $booking->event_date . "</td>";
    echo "<td>" . $booking->start_time . "</td>";
    echo "<td>" . $booking->guests . "</td>";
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
