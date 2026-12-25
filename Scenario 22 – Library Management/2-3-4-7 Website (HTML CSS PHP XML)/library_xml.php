<?php
// CHANGE: XML file name for this scenario
$file = "library.xml";
$xml = simplexml_load_file($file);
$message = "";

// ADD: runs when "Add" is clicked
if (isset($_POST["add"])) {

  // 1. Receive the form data
  // CHANGE: Form field names for this scenario
  $name = $_POST["name"];
  $email = $_POST["email"];
  $book = $_POST["book"];
  $loan_date = $_POST["loan_date"];
  $due_date = $_POST["due_date"];

  if ($name == "" || $email == "" || $book == ""
      || $loan_date == "" || $due_date == "") {
    $message = "Please complete all fields.";
  } else {
    // 2. Add the new loan with a unique ID
    // CHANGE: XML element names for this scenario
    $loan = $xml->addChild("loan");
    $loan->addAttribute("id", uniqid());
    $loan->name = $name;
    $loan->email = $email;
    $loan->book = $book;
    $loan->loan_date = $loan_date;
    $loan->due_date = $due_date;

    // 3. Save the XML file
    $xml->asXML($file);
    $message = "Loan added successfully.";
  }
}

// DELETE: runs when "Delete" is clicked
if (isset($_POST["delete"])) {
  $id = $_POST["id"];
  $message = "Loan ID was not found.";

  // Look at every loan and compare the ID
  foreach ($xml->loan as $loan) {
    if ($loan["id"] == $id) {
      unset($loan[0]);
      $xml->asXML($file);
      $message = "Loan deleted successfully.";
      break;
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Loan Records</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<!-- CHANGE: logo image and website name -->
<header>
  <img src="logo.png" alt="Logo" width="60" height="60">
  <h1>[Library Name]</h1>
</header>

<!-- CHANGE: link names and the XML file name -->
<nav>
  <a href="index.html#page1">Home</a>
  <a href="index.html#page2">Borrow a Book</a>
  <a href="library_xml.php">Records</a>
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
<h2 id="add">Add Loan</h2>
<form action="library_xml.php" method="POST">
  <label for="name">Name</label>
  <input type="text" id="name" name="name" required>
  <label for="email">Email</label>
  <input type="email" id="email" name="email" required>
  <label for="book">Book</label>
  <select id="book" name="book" required>
    <option value="">Choose</option>
    <option>Science Book</option>
    <option>History Book</option>
    <option>Story Book</option>
  </select>
  <label for="loan_date">Loan Date</label>
  <input type="date" id="loan_date" name="loan_date" required>
  <label for="due_date">Due Date</label>
  <input type="date" id="due_date" name="due_date" required>
  <button type="submit" name="add">Add</button>
</form>
</div>

<div class="box">
<!-- DELETE FORM -->
<h2 id="delete">Delete Loan</h2>
<form action="library_xml.php" method="POST">
  <label for="id">Loan ID</label>
  <input type="text" id="id" name="id" required>
  <button type="submit" name="delete" class="delete">Delete</button>
</form>
</div>
</div>

<!-- LIST: shows every loan in the XML file -->
<h2 id="list">Loan List</h2>
<table>
  <tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Book</th>
    <th>Loan Date</th>
    <th>Due Date</th>
  </tr>
  <?php
  // CHANGE: XML element names for this scenario
  foreach ($xml->loan as $loan) {
    echo "<tr>";
    echo "<td>" . $loan["id"] . "</td>";
    echo "<td>" . $loan->name . "</td>";
    echo "<td>" . $loan->email . "</td>";
    echo "<td>" . $loan->book . "</td>";
    echo "<td>" . $loan->loan_date . "</td>";
    echo "<td>" . $loan->due_date . "</td>";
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
