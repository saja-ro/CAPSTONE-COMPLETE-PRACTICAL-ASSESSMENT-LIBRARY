<?php
include "connection.php";

$message = "";
$message_class = "message-error";
$show_applet = false;

if (isset($_POST["customer_id"])) {
    $customer_id = $_POST["customer_id"];
    $item_id = $_POST["item_id"];
    $quantity = $_POST["quantity"];
    $today = date("Y-m-d");

    $person_result = mysqli_query($conn, "SELECT * FROM Customers WHERE CustomerID = '$customer_id'");
    $item_result = mysqli_query($conn, "SELECT * FROM Items WHERE ItemID = '$item_id'");

    if ($customer_id == "" || $item_id == "" || $quantity == "") {
        $message = "Error: please complete all fields.";
    } elseif ($quantity < 1) {
        $message = "Error: the quantity must be at least 1.";
    } elseif (mysqli_num_rows($person_result) == 0) {
        $message = "Error: customer ID $customer_id does not exist.";
    } elseif (mysqli_num_rows($item_result) == 0) {
        $message = "Error: item ID $item_id does not exist.";
    } else {
        $item = mysqli_fetch_assoc($item_result);

        if ($quantity > $item["Stock"]) {
            $message = "Sorry, not enough copies in stock.";
            $show_applet = true;
        } else {
            $line_total = $quantity * $item["Price"];
            $insert_sql = "INSERT INTO Orders (CustomerID, ItemID, OrderDate, Quantity, LineTotal)
                           VALUES ('$customer_id', '$item_id', '$today', '$quantity', '$line_total')";

            if (mysqli_query($conn, $insert_sql)) {
                mysqli_query($conn, "UPDATE Items SET Stock = Stock - $quantity WHERE ItemID = '$item_id'");
                $message = "Saved. Order ID: " . mysqli_insert_id($conn) . " – total: " . $line_total;
                $message_class = "message-ok";
            } else {
                $message = "Error: could not save. " . mysqli_error($conn);
            }
        }
    }
} else {
    $message = "Error: please use the form on the Catalogue page.";
}
?>
<!-- Page part: header, menu and footer are the same as catalogue.html -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>[Business name] - Catalogue</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="logo">Logo</div>
        <h1>[Business name]</h1>
    </header>
    <nav>
        <a href="catalogue.html">Home</a>
        <a href="catalogue.html#list" class="active">Catalogue</a>
        <a href="customer_orders.php">My Orders</a>
        <a href="contact.html">Contact</a>
    </nav>
    <main>
        <section>
            <p class="<?php echo $message_class; ?>"><?php echo $message; ?></p>
            <p><a href="catalogue.html">Back</a></p>
        </section>
        <?php if ($show_applet) { ?>
            <!-- Java Applet message (JDK 8 appletviewer only) -->
            <applet code="MessageApplet.class" archive="MessageApplet.jar" width="600" height="100"></applet>
        <?php } ?>
    </main>
    <footer>
        <div>Contact: [phone] | [email]</div>
        <div>
            <a href="https://www.facebook.com">Facebook</a>
            <a href="https://www.instagram.com">Instagram</a>
        </div>
    </footer>
</body>
</html>
