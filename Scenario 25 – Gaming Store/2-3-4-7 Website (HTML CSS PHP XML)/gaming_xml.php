<?php
// CHANGE: XML file name for this scenario
$file = "gaming.xml";
$xml = simplexml_load_file($file);
$message = "";

// ADD: runs when "Add" is clicked
if (isset($_POST["add"])) {

  // 1. Receive the form data
  // CHANGE: Form field names for this scenario
  $name = $_POST["name"];
  $email = $_POST["email"];
  $game = $_POST["game"];
  $platform = $_POST["platform"];
  $quantity = $_POST["quantity"];

  if ($name == "" || $email == "" || $game == ""
      || $platform == "" || $quantity == "") {
    $message = "Please complete all fields.";
  } else {
    // 2. Add the new purchase with a unique ID
    // CHANGE: XML element names for this scenario
    $purchase = $xml->addChild("purchase");
    $purchase->addAttribute("id", uniqid());
    $purchase->name = $name;
    $purchase->email = $email;
    $purchase->game = $game;
    $purchase->platform = $platform;
    $purchase->quantity = $quantity;

    // 3. Save the XML file
    $xml->asXML($file);
    $message = "Purchase added successfully.";
  }
}

// DELETE: runs when "Delete" is clicked
if (isset($_POST["delete"])) {
  $id = $_POST["id"];
  $message = "Purchase ID was not found.";

  // Look at every purchase and compare the ID
  foreach ($xml->purchase as $purchase) {
    if ($purchase["id"] == $id) {
      unset($purchase[0]);
      $xml->asXML($file);
      $message = "Purchase deleted successfully.";
      break;
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Purchase Records</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<!-- CHANGE: logo image and website name -->
<header>
  <img src="logo.png" alt="Logo" width="60" height="60">
  <h1>[Game Store Name]</h1>
</header>

<!-- CHANGE: link names and the XML file name -->
<nav>
  <a href="index.html#page1">Home</a>
  <a href="index.html#page2">Buy a Game</a>
  <a href="gaming_xml.php">Records</a>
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
<h2 id="add">Add Purchase</h2>
<form action="gaming_xml.php" method="POST">
  <label for="name">Name</label>
  <input type="text" id="name" name="name" required>
  <label for="email">Email</label>
  <input type="email" id="email" name="email" required>
  <label for="game">Game</label>
  <select id="game" name="game" required>
    <option value="">Choose</option>
    <option>Racing Game</option>
    <option>Puzzle Game</option>
    <option>Sports Game</option>
  </select>
  <label for="platform">Platform</label>
  <select id="platform" name="platform" required>
    <option value="">Choose</option>
    <option>PC</option>
    <option>Console</option>
    <option>Mobile</option>
  </select>
  <label for="quantity">Quantity</label>
  <input type="number" id="quantity" name="quantity"
         min="1" max="10" required>
  <button type="submit" name="add">Add</button>
</form>
</div>

<div class="box">
<!-- DELETE FORM -->
<h2 id="delete">Delete Purchase</h2>
<form action="gaming_xml.php" method="POST">
  <label for="id">Purchase ID</label>
  <input type="text" id="id" name="id" required>
  <button type="submit" name="delete" class="delete">Delete</button>
</form>
</div>
</div>

<!-- LIST: shows every purchase in the XML file -->
<h2 id="list">Purchase List</h2>
<table>
  <tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Game</th>
    <th>Platform</th>
    <th>Quantity</th>
  </tr>
  <?php
  // CHANGE: XML element names for this scenario
  foreach ($xml->purchase as $purchase) {
    echo "<tr>";
    echo "<td>" . $purchase["id"] . "</td>";
    echo "<td>" . $purchase->name . "</td>";
    echo "<td>" . $purchase->email . "</td>";
    echo "<td>" . $purchase->game . "</td>";
    echo "<td>" . $purchase->platform . "</td>";
    echo "<td>" . $purchase->quantity . "</td>";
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
