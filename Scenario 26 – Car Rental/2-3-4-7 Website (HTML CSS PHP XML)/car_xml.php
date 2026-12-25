<?php
// CHANGE: XML file name for this scenario
$file = "car.xml";
$xml = simplexml_load_file($file);
$message = "";

// ADD: runs when "Add" is clicked
if (isset($_POST["add"])) {

  // 1. Receive the form data
  // CHANGE: Form field names for this scenario
  $name = $_POST["name"];
  $email = $_POST["email"];
  $car = $_POST["car"];
  $pickup_date = $_POST["pickup_date"];
  $return_date = $_POST["return_date"];

  if ($name == "" || $email == "" || $car == ""
      || $pickup_date == "" || $return_date == "") {
    $message = "Please complete all fields.";
  } else {
    // 2. Add the new rental with a unique ID
    // CHANGE: XML element names for this scenario
    $rental = $xml->addChild("rental");
    $rental->addAttribute("id", uniqid());
    $rental->name = $name;
    $rental->email = $email;
    $rental->car = $car;
    $rental->pickup_date = $pickup_date;
    $rental->return_date = $return_date;

    // 3. Save the XML file
    $xml->asXML($file);
    $message = "Rental added successfully.";
  }
}

// DELETE: runs when "Delete" is clicked
if (isset($_POST["delete"])) {
  $id = $_POST["id"];
  $message = "Rental ID was not found.";

  // Look at every rental and compare the ID
  foreach ($xml->rental as $rental) {
    if ($rental["id"] == $id) {
      unset($rental[0]);
      $xml->asXML($file);
      $message = "Rental deleted successfully.";
      break;
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Rental Records</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<!-- CHANGE: logo image and website name -->
<header>
  <img src="logo.png" alt="Logo" width="60" height="60">
  <h1>[Car Rental Name]</h1>
</header>

<!-- CHANGE: link names and the XML file name -->
<nav>
  <a href="index.html#page1">Home</a>
  <a href="index.html#page2">Rent a Car</a>
  <a href="car_xml.php">Records</a>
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
<h2 id="add">Add Rental</h2>
<form action="car_xml.php" method="POST">
  <label for="name">Name</label>
  <input type="text" id="name" name="name" required>
  <label for="email">Email</label>
  <input type="email" id="email" name="email" required>
  <label for="car">Car</label>
  <select id="car" name="car" required>
    <option value="">Choose</option>
    <option>Car 1 Small</option>
    <option>Car 2 Family</option>
    <option>Car 3 Van</option>
  </select>
  <label for="pickup_date">Pick-up Date</label>
  <input type="date" id="pickup_date"
         name="pickup_date" required>
  <label for="return_date">Return Date</label>
  <input type="date" id="return_date"
         name="return_date" required>
  <button type="submit" name="add">Add</button>
</form>
</div>

<div class="box">
<!-- DELETE FORM -->
<h2 id="delete">Delete Rental</h2>
<form action="car_xml.php" method="POST">
  <label for="id">Rental ID</label>
  <input type="text" id="id" name="id" required>
  <button type="submit" name="delete" class="delete">Delete</button>
</form>
</div>
</div>

<!-- LIST: shows every rental in the XML file -->
<h2 id="list">Rental List</h2>
<table>
  <tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Car</th>
    <th>Pick-up Date</th>
    <th>Return Date</th>
  </tr>
  <?php
  // CHANGE: XML element names for this scenario
  foreach ($xml->rental as $rental) {
    echo "<tr>";
    echo "<td>" . $rental["id"] . "</td>";
    echo "<td>" . $rental->name . "</td>";
    echo "<td>" . $rental->email . "</td>";
    echo "<td>" . $rental->car . "</td>";
    echo "<td>" . $rental->pickup_date . "</td>";
    echo "<td>" . $rental->return_date . "</td>";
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
