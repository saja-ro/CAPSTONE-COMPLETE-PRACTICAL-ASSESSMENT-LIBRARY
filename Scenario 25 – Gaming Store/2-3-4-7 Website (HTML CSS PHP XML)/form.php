<?php
// DATABASE CONNECTION
// CHANGE: Database name for this scenario
$conn = mysqli_connect("localhost", "root", "", "gaming_db");
mysqli_report(MYSQLI_REPORT_OFF); // Use my error message
$message = "";

// SAVE: runs when "Buy Game" is clicked
if (isset($_POST["save"])) {

  // 1. Receive the form data
  // CHANGE: Form field names for this scenario
  $name = $_POST["name"];
  $email = $_POST["email"];
  $game = $_POST["game"];
  $platform = $_POST["platform"];
  $quantity = $_POST["quantity"];

  // 2. Find the customer
  // CHANGE: Table name for this scenario
  $sql = "SELECT * FROM customer
          WHERE name = '$name' AND email = '$email'";
  $result = mysqli_query($conn, $sql);
  $customer = mysqli_fetch_assoc($result);

  // 3. Check the data
  if ($name == "" || $email == "" || $game == ""
      || $platform == "" || $quantity == "") {
    $message = "Please complete all fields.";
  } elseif ($quantity < 1 || $quantity > 10) {
    $message = "Quantity must be from 1 to 10.";
  } elseif ($customer == false) {
    $message = "This customer is not registered.";
  } else {
    // 4. Save the purchase
    $customer_id = $customer["customer_id"];
    $sql = "INSERT INTO purchase
            (customer_id, game, platform, quantity)
            VALUES ('$customer_id', '$game',
                    '$platform', '$quantity')";
    if (mysqli_query($conn, $sql)) {
      $id = mysqli_insert_id($conn);
      $message = "Purchase completed successfully. Purchase ID: " . $id;
    } else {
      $message = "Purchase was not saved. Please try again.";
    }
  }
}

// CANCEL: nothing is saved
if (isset($_POST["cancel"])) {
  $message = "Purchase cancelled. Nothing was saved.";
}

// DELETE: removes the purchase with this ID
if (isset($_POST["delete"])) {
  $purchase_id = $_POST["purchase_id"];
  $sql = "DELETE FROM purchase WHERE purchase_id = '$purchase_id'";
  mysqli_query($conn, $sql);

  if (mysqli_affected_rows($conn) == 0) {
    $message = "Purchase ID was not found.";
  } else {
    $message = "Purchase deleted successfully.";
  }
}

// SHOW THE MESSAGE
echo "<p>" . $message . "</p>";
echo "<a href='index.html#page2'>Back to the form</a>";
?>
