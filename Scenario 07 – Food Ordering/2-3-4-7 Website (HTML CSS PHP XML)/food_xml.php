<?php
// CHANGE: XML file name for this scenario
$file = "food.xml";
$xml = simplexml_load_file($file);
$message = "";

// ADD: runs when "Add" is clicked
if (isset($_POST["add"])) {

  // 1. Receive the form data
  // CHANGE: Form field names for this scenario
  $name = $_POST["name"];
  $email = $_POST["email"];
  $food_item = $_POST["food_item"];
  $quantity = $_POST["quantity"];
  $address = $_POST["address"];

  if ($name == "" || $email == "" || $food_item == ""
      || $quantity == "" || $address == "") {
    $message = "Please complete all fields.";
  } else {
    // 2. Add the new order with a unique ID
    // CHANGE: XML element names for this scenario
    $order = $xml->addChild("order");
    $order->addAttribute("id", uniqid());
    $order->name = $name;
    $order->email = $email;
    $order->food_item = $food_item;
    $order->quantity = $quantity;
    $order->address = $address;

    // 3. Save the XML file
    $xml->asXML($file);
    $message = "Order added successfully.";
  }
}

// DELETE: runs when "Delete" is clicked
if (isset($_POST["delete"])) {
  $id = $_POST["id"];
  $message = "Order ID was not found.";

  // Look at every order and compare the ID
  foreach ($xml->order as $order) {
    if ($order["id"] == $id) {
      unset($order[0]);
      $xml->asXML($file);
      $message = "Order deleted successfully.";
      break;
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Order Records</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<!-- CHANGE: logo image and website name -->
<header>
  <img src="logo.png" alt="Logo" width="60" height="60">
  <h1>[Restaurant Name]</h1>
</header>

<!-- CHANGE: link names and the XML file name -->
<nav>
  <a href="index.html#page1">Home</a>
  <a href="index.html#page2">Order Food</a>
  <a href="food_xml.php">Records</a>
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
<h2 id="add">Add Order</h2>
<form action="food_xml.php" method="POST">
  <label for="name">Name</label>
  <input type="text" id="name" name="name" required>
  <label for="email">Email</label>
  <input type="email" id="email" name="email" required>
  <label for="food_item">Food Item</label>
  <select id="food_item" name="food_item" required>
    <option value="">Choose</option>
    <option>Burger</option>
    <option>Pizza</option>
    <option>Salad</option>
  </select>
  <label for="quantity">Quantity</label>
  <input type="number" id="quantity" name="quantity"
         min="1" max="10" required>
  <label for="address">Delivery Address</label>
  <input type="text" id="address" name="address" required>
  <button type="submit" name="add">Add</button>
</form>
</div>

<div class="box">
<!-- DELETE FORM -->
<h2 id="delete">Delete Order</h2>
<form action="food_xml.php" method="POST">
  <label for="id">Order ID</label>
  <input type="text" id="id" name="id" required>
  <button type="submit" name="delete" class="delete">Delete</button>
</form>
</div>
</div>

<!-- LIST: shows every order in the XML file -->
<h2 id="list">Order List</h2>
<table>
  <tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Food Item</th>
    <th>Quantity</th>
    <th>Delivery Address</th>
  </tr>
  <?php
  // CHANGE: XML element names for this scenario
  foreach ($xml->order as $order) {
    echo "<tr>";
    echo "<td>" . $order["id"] . "</td>";
    echo "<td>" . $order->name . "</td>";
    echo "<td>" . $order->email . "</td>";
    echo "<td>" . $order->food_item . "</td>";
    echo "<td>" . $order->quantity . "</td>";
    echo "<td>" . $order->address . "</td>";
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
