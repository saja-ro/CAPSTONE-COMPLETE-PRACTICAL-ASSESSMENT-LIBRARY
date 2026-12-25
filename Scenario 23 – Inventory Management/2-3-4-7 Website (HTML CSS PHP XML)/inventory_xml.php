<?php
// CHANGE: XML file name for this scenario
$file = "inventory.xml";
$xml = simplexml_load_file($file);
$message = "";

// ADD: runs when "Add" is clicked
if (isset($_POST["add"])) {

  // 1. Receive the form data
  // CHANGE: Form field names for this scenario
  $name = $_POST["name"];
  $phone = $_POST["phone"];
  $product = $_POST["product"];
  $movement_type = $_POST["movement_type"];
  $quantity = $_POST["quantity"];

  if ($name == "" || $phone == "" || $product == ""
      || $movement_type == "" || $quantity == "") {
    $message = "Please complete all fields.";
  } else {
    // 2. Add the new movement with a unique ID
    // CHANGE: XML element names for this scenario
    $movement = $xml->addChild("movement");
    $movement->addAttribute("id", uniqid());
    $movement->name = $name;
    $movement->phone = $phone;
    $movement->product = $product;
    $movement->movement_type = $movement_type;
    $movement->quantity = $quantity;

    // 3. Save the XML file
    $xml->asXML($file);
    $message = "Movement added successfully.";
  }
}

// DELETE: runs when "Delete" is clicked
if (isset($_POST["delete"])) {
  $id = $_POST["id"];
  $message = "Movement ID was not found.";

  // Look at every movement and compare the ID
  foreach ($xml->movement as $movement) {
    if ($movement["id"] == $id) {
      unset($movement[0]);
      $xml->asXML($file);
      $message = "Movement deleted successfully.";
      break;
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Movement Records</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<!-- CHANGE: logo image and website name -->
<header>
  <img src="logo.png" alt="Logo" width="60" height="60">
  <h1>[Warehouse Name]</h1>
</header>

<!-- CHANGE: link names and the XML file name -->
<nav>
  <a href="index.html#page1">Home</a>
  <a href="index.html#page2">Record a Movement</a>
  <a href="inventory_xml.php">Records</a>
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
<h2 id="add">Add Movement</h2>
<form action="inventory_xml.php" method="POST">
  <label for="name">Name</label>
  <input type="text" id="name" name="name" required>
  <label for="phone">Phone</label>
  <input type="text" id="phone" name="phone" required>
  <label for="product">Product</label>
  <select id="product" name="product" required>
    <option value="">Choose</option>
    <option>Paper</option>
    <option>Pens</option>
    <option>Folders</option>
  </select>
  <label for="movement_type">Movement Type</label>
  <select id="movement_type" name="movement_type" required>
    <option value="">Choose</option>
    <option>IN</option>
    <option>OUT</option>
  </select>
  <label for="quantity">Quantity</label>
  <input type="number" id="quantity" name="quantity"
         min="1" required>
  <button type="submit" name="add">Add</button>
</form>
</div>

<div class="box">
<!-- DELETE FORM -->
<h2 id="delete">Delete Movement</h2>
<form action="inventory_xml.php" method="POST">
  <label for="id">Movement ID</label>
  <input type="text" id="id" name="id" required>
  <button type="submit" name="delete" class="delete">Delete</button>
</form>
</div>
</div>

<!-- LIST: shows every movement in the XML file -->
<h2 id="list">Movement List</h2>
<table>
  <tr>
    <th>ID</th>
    <th>Name</th>
    <th>Phone</th>
    <th>Product</th>
    <th>Movement Type</th>
    <th>Quantity</th>
  </tr>
  <?php
  // CHANGE: XML element names for this scenario
  foreach ($xml->movement as $movement) {
    echo "<tr>";
    echo "<td>" . $movement["id"] . "</td>";
    echo "<td>" . $movement->name . "</td>";
    echo "<td>" . $movement->phone . "</td>";
    echo "<td>" . $movement->product . "</td>";
    echo "<td>" . $movement->movement_type . "</td>";
    echo "<td>" . $movement->quantity . "</td>";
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
