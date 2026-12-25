<?php
// CHANGE: XML file name for this scenario
$file = "course.xml";
$xml = simplexml_load_file($file);
$message = "";

// ADD: runs when "Add" is clicked
if (isset($_POST["add"])) {

  // 1. Receive the form data
  // CHANGE: Form field names for this scenario
  $name = $_POST["name"];
  $email = $_POST["email"];
  $course = $_POST["course"];

  if ($name == "" || $email == "" || $course == "") {
    $message = "Please complete all fields.";
  } else {
    // 2. Add the new registration with a unique ID
    // CHANGE: XML element names for this scenario
    $registration = $xml->addChild("registration");
    $registration->addAttribute("id", uniqid());
    $registration->name = $name;
    $registration->email = $email;
    $registration->course = $course;

    // 3. Save the XML file
    $xml->asXML($file);
    $message = "Registration added successfully.";
  }
}

// DELETE: runs when "Delete" is clicked
if (isset($_POST["delete"])) {
  $id = $_POST["id"];
  $message = "Registration ID was not found.";

  // Look at every registration and compare the ID
  foreach ($xml->registration as $registration) {
    if ($registration["id"] == $id) {
      unset($registration[0]);
      $xml->asXML($file);
      $message = "Registration deleted successfully.";
      break;
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Registration Records</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<!-- CHANGE: logo image and website name -->
<header>
  <img src="logo.png" alt="Logo" width="60" height="60">
  <h1>[College Name]</h1>
</header>

<!-- CHANGE: link names and the XML file name -->
<nav>
  <a href="index.html#page1">Home</a>
  <a href="index.html#page2">Register for a Course</a>
  <a href="course_xml.php">Records</a>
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
<h2 id="add">Add Registration</h2>
<form action="course_xml.php" method="POST">
  <label for="name">Name</label>
  <input type="text" id="name" name="name" required>
  <label for="email">Email</label>
  <input type="email" id="email" name="email" required>
  <label for="course">Course</label>
  <select id="course" name="course" required>
    <option value="">Choose</option>
    <option>Web Design</option>
    <option>Database Basics</option>
    <option>Java Programming</option>
  </select>
  <button type="submit" name="add">Add</button>
</form>
</div>

<div class="box">
<!-- DELETE FORM -->
<h2 id="delete">Delete Registration</h2>
<form action="course_xml.php" method="POST">
  <label for="id">Registration ID</label>
  <input type="text" id="id" name="id" required>
  <button type="submit" name="delete" class="delete">Delete</button>
</form>
</div>
</div>

<!-- LIST: shows every registration in the XML file -->
<h2 id="list">Registration List</h2>
<table>
  <tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Course</th>
  </tr>
  <?php
  // CHANGE: XML element names for this scenario
  foreach ($xml->registration as $registration) {
    echo "<tr>";
    echo "<td>" . $registration["id"] . "</td>";
    echo "<td>" . $registration->name . "</td>";
    echo "<td>" . $registration->email . "</td>";
    echo "<td>" . $registration->course . "</td>";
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
