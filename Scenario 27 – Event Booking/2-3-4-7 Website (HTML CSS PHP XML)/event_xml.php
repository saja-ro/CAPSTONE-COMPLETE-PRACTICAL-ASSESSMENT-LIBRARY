<?php
// CHANGE: XML file name for this scenario
$file = "event.xml";
$xml = simplexml_load_file($file);
$message = "";

// ADD: runs when "Add" is clicked
if (isset($_POST["add"])) {

  // 1. Receive the form data
  // CHANGE: Form field names for this scenario
  $name = $_POST["name"];
  $email = $_POST["email"];
  $event_name = $_POST["event_name"];
  $event_date = $_POST["event_date"];
  $seats = $_POST["seats"];

  if ($name == "" || $email == "" || $event_name == ""
      || $event_date == "" || $seats == "") {
    $message = "Please complete all fields.";
  } else {
    // 2. Add the new ticket with a unique ID
    // CHANGE: XML element names for this scenario
    $ticket = $xml->addChild("ticket");
    $ticket->addAttribute("id", uniqid());
    $ticket->name = $name;
    $ticket->email = $email;
    $ticket->event_name = $event_name;
    $ticket->event_date = $event_date;
    $ticket->seats = $seats;

    // 3. Save the XML file
    $xml->asXML($file);
    $message = "Ticket added successfully.";
  }
}

// DELETE: runs when "Delete" is clicked
if (isset($_POST["delete"])) {
  $id = $_POST["id"];
  $message = "Ticket ID was not found.";

  // Look at every ticket and compare the ID
  foreach ($xml->ticket as $ticket) {
    if ($ticket["id"] == $id) {
      unset($ticket[0]);
      $xml->asXML($file);
      $message = "Ticket deleted successfully.";
      break;
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Ticket Records</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<!-- CHANGE: logo image and website name -->
<header>
  <img src="logo.png" alt="Logo" width="60" height="60">
  <h1>[Events Name]</h1>
</header>

<!-- CHANGE: link names and the XML file name -->
<nav>
  <a href="index.html#page1">Home</a>
  <a href="index.html#page2">Book Tickets</a>
  <a href="event_xml.php">Records</a>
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
<h2 id="add">Add Ticket</h2>
<form action="event_xml.php" method="POST">
  <label for="name">Name</label>
  <input type="text" id="name" name="name" required>
  <label for="email">Email</label>
  <input type="email" id="email" name="email" required>
  <label for="event_name">Event</label>
  <select id="event_name" name="event_name" required>
    <option value="">Choose</option>
    <option>Concert</option>
    <option>Exhibition</option>
    <option>Workshop</option>
  </select>
  <label for="event_date">Event Date</label>
  <input type="date" id="event_date" name="event_date" required>
  <label for="seats">Seats</label>
  <input type="number" id="seats" name="seats"
         min="1" max="10" required>
  <button type="submit" name="add">Add</button>
</form>
</div>

<div class="box">
<!-- DELETE FORM -->
<h2 id="delete">Delete Ticket</h2>
<form action="event_xml.php" method="POST">
  <label for="id">Ticket ID</label>
  <input type="text" id="id" name="id" required>
  <button type="submit" name="delete" class="delete">Delete</button>
</form>
</div>
</div>

<!-- LIST: shows every ticket in the XML file -->
<h2 id="list">Ticket List</h2>
<table>
  <tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Event</th>
    <th>Event Date</th>
    <th>Seats</th>
  </tr>
  <?php
  // CHANGE: XML element names for this scenario
  foreach ($xml->ticket as $ticket) {
    echo "<tr>";
    echo "<td>" . $ticket["id"] . "</td>";
    echo "<td>" . $ticket->name . "</td>";
    echo "<td>" . $ticket->email . "</td>";
    echo "<td>" . $ticket->event_name . "</td>";
    echo "<td>" . $ticket->event_date . "</td>";
    echo "<td>" . $ticket->seats . "</td>";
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
