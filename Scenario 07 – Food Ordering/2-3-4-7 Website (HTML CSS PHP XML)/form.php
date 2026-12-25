<?php
// DATABASE CONNECTION
// CHANGE: Database name for this scenario
$conn = mysqli_connect("localhost", "root", "", "food_db");
mysqli_report(MYSQLI_REPORT_OFF); // Use my error message
$message = "";

// SAVE: runs when "Order Now" is clicked
if (isset($_POST["save"])) {

  // 1. Receive the form data
  // CHANGE: Form field names for this scenario
  $name = $_POST["name"];
  $email = $_POST["email"];
  $food_item = $_POST["food_item"];
  $quantity = $_POST["quantity"];
  $address = $_POST["address"];

  // 2. Find the customer
  // CHANGE: Table name for this scenario
  $sql = "SELECT * FROM customer
          WHERE name = '$name' AND email = '$email'";
  $result = mysqli_query($conn, $sql);
  $customer = mysqli_fetch_assoc($result);

  // 3. Check the data
  if ($name == "" || $email == "" || $food_item == ""
      || $quantity == "" || $address == "") {
    $message = "Please complete all fields.";
  } elseif ($quantity < 1 || $quantity > 10) {
    $message = "Quantity must be from 1 to 10.";
  } elseif ($customer == false) {
    $message = "This customer is not registered.";
  } else {
    // 4. Save the order
    $customer_id = $customer["customer_id"];
    $sql = "INSERT INTO orders
            (customer_id, food_item, quantity, address)
            VALUES ('$customer_id', '$food_item',
                    '$quantity', '$address')";
    if (mysqli_query($conn, $sql)) {
      $id = mysqli_insert_id($conn);
      $message = "Food order received. Order ID: " . $id;
    } else {
      $message = "Order was not saved. Please try again.";
    }
  }
}

// CANCEL: nothing is saved
if (isset($_POST["cancel"])) {
  $message = "Order cancelled. Nothing was saved.";
}

// DELETE: removes the order with this ID
if (isset($_POST["delete"])) {
  $order_id = $_POST["order_id"];
  $sql = "DELETE FROM orders WHERE order_id = '$order_id'";
  mysqli_query($conn, $sql);

  if (mysqli_affected_rows($conn) == 0) {
    $message = "Order ID was not found.";
  } else {
    $message = "Order deleted successfully.";
  }
}

// SHOW THE MESSAGE
echo "<p>" . $message . "</p>";
echo "<a href='index.html#page2'>Back to the form</a>";
?>
