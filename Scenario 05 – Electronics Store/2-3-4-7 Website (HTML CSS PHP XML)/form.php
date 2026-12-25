<?php
// DATABASE CONNECTION
// CHANGE: Database name for this scenario
$conn = mysqli_connect("localhost", "root", "", "electronics_db");
mysqli_report(MYSQLI_REPORT_OFF); // Use my error message
$message = "";

// SAVE: runs when "Place Order" is clicked
if (isset($_POST["save"])) {

  // 1. Receive the form data
  // CHANGE: Form field names for this scenario
  $name = $_POST["name"];
  $email = $_POST["email"];
  $product = $_POST["product"];
  $quantity = $_POST["quantity"];
  $order_date = $_POST["order_date"];

  // 2. Find the customer
  // CHANGE: Table name for this scenario
  $sql = "SELECT * FROM customer
          WHERE name = '$name' AND email = '$email'";
  $result = mysqli_query($conn, $sql);
  $customer = mysqli_fetch_assoc($result);

  // 3. Check the data
  if ($name == "" || $email == "" || $product == ""
      || $quantity == "" || $order_date == "") {
    $message = "Please complete all fields.";
  } elseif ($order_date < date("Y-m-d")) {
    $message = "Order Date cannot be in the past.";
  } elseif ($customer == false) {
    $message = "This customer is not registered.";
  } else {
    // 4. Save the order
    $customer_id = $customer["customer_id"];
    $sql = "INSERT INTO orders
            (customer_id, product, quantity, order_date)
            VALUES ('$customer_id', '$product',
                    '$quantity', '$order_date')";
    if (mysqli_query($conn, $sql)) {
      $id = mysqli_insert_id($conn);
      $message = "Order submitted successfully. Order ID: " . $id;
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
