<?php
// DATABASE CONNECTION
// CHANGE: Database name for this scenario
$conn = mysqli_connect("localhost", "root", "", "inventory_db");
mysqli_report(MYSQLI_REPORT_OFF); // Use my error message
$message = "";

// SAVE: runs when "Record" is clicked
if (isset($_POST["save"])) {

  // 1. Receive the form data
  // CHANGE: Form field names for this scenario
  $name = $_POST["name"];
  $phone = $_POST["phone"];
  $product = $_POST["product"];
  $movement_type = $_POST["movement_type"];
  $quantity = $_POST["quantity"];

  // 2. Find the supplier
  // CHANGE: Table name for this scenario
  $sql = "SELECT * FROM supplier
          WHERE name = '$name' AND phone = '$phone'";
  $result = mysqli_query($conn, $sql);
  $supplier = mysqli_fetch_assoc($result);

  // Find the stock of this product
  $sql = "SELECT * FROM product WHERE product_name = '$product'";
  $result = mysqli_query($conn, $sql);
  $item = mysqli_fetch_assoc($result);

  // 3. Check the data
  if ($name == "" || $phone == "" || $product == ""
      || $movement_type == "" || $quantity == "") {
    $message = "Please complete all fields.";
  } elseif ($quantity < 1) {
    $message = "Quantity must be 1 or more.";
  } elseif ($supplier == false) {
    $message = "This supplier is not registered.";
  } elseif ($movement_type == "OUT" && $quantity > $item["stock"]) {
    $message = "Sorry, not enough stock to remove.";
  } else {
    // 4. Save the movement
    $supplier_id = $supplier["supplier_id"];
    $sql = "INSERT INTO movement
            (supplier_id, product, movement_type, quantity)
            VALUES ('$supplier_id', '$product',
                    '$movement_type', '$quantity')";
    if (mysqli_query($conn, $sql)) {
      $id = mysqli_insert_id($conn);
      $message = "Movement saved. Stock is updated. Movement ID: " . $id;
      // IN adds to the stock, OUT subtracts
      if ($movement_type == "IN") {
        $sql = "UPDATE product SET stock = stock + '$quantity'
                WHERE product_name = '$product'";
      } else {
        $sql = "UPDATE product SET stock = stock - '$quantity'
                WHERE product_name = '$product'";
      }
      mysqli_query($conn, $sql);
    } else {
      $message = "Movement was not saved. Please try again.";
    }
  }
}

// CANCEL: nothing is saved
if (isset($_POST["cancel"])) {
  $message = "Movement cancelled. Nothing was saved.";
}

// DELETE: removes the movement with this ID
if (isset($_POST["delete"])) {
  $movement_id = $_POST["movement_id"];
  $sql = "DELETE FROM movement WHERE movement_id = '$movement_id'";
  mysqli_query($conn, $sql);

  if (mysqli_affected_rows($conn) == 0) {
    $message = "Movement ID was not found.";
  } else {
    $message = "Movement deleted successfully.";
  }
}

// SHOW THE MESSAGE
echo "<p>" . $message . "</p>";
echo "<a href='index.html#page2'>Back to the form</a>";
?>
