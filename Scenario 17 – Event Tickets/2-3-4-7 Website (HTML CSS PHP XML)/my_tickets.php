<?php
include "connection.php";

$person_name = "";
$message = "";
$rows = array();

if (isset($_POST["customer_id"])) {
    $customer_id = $_POST["customer_id"];

    $person_result = mysqli_query($conn, "SELECT * FROM Customers WHERE CustomerID = '$customer_id'");

    if (mysqli_num_rows($person_result) == 0) {
        $message = "Error: customer ID $customer_id does not exist.";
    } else {
        $person = mysqli_fetch_assoc($person_result);
        $person_name = $person["FirstName"] . " " . $person["LastName"];

        $list_result = mysqli_query($conn, "SELECT * FROM TicketOrders WHERE CustomerID = '$customer_id' ORDER BY OrderDate");

        while ($row = mysqli_fetch_assoc($list_result)) {
            $item_id = $row["EventID"];
            $item_result = mysqli_query($conn, "SELECT EventName FROM Events WHERE EventID = '$item_id'");
            $item = mysqli_fetch_assoc($item_result);
            $row["ItemName"] = $item["EventName"];
            $rows[] = $row;
        }

        if (count($rows) == 0) {
            $message = "No records found for this customer.";
        }
    }
}
?>
<!-- Header, menu and footer are the same as events.html -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>[Business name] - Events</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="logo">Logo</div>
        <h1>[Business name]</h1>
    </header>
    <nav>
        <a href="events.html">Home</a>
        <a href="events.html#list" class="active">Events</a>
        <a href="my_tickets.php">My Tickets</a>
        <a href="contact.html">Contact</a>
    </nav>
    <main>
        <section>
            <h2>My Tickets</h2>
            <form action="my_tickets.php" method="POST">
                <label for="customer_id">Customer ID</label>
                <input type="number" id="customer_id" name="customer_id" min="1" required>
                <button type="submit">Show</button>
            </form>
        </section>
        <section>
            <h2>Tickets for: <?php echo $person_name; ?></h2>
            <p class="message-error"><?php echo $message; ?></p>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Event</th>
                    <th>EventName</th>
                    <th>Date</th>
                    <th>Qty</th>
                    <th>Total</th>
                </tr>
                <?php foreach ($rows as $row) { ?>
                    <tr>
                        <td><?php echo $row["TicketOrderID"]; ?></td>
                        <td><?php echo $row["EventID"]; ?></td>
                        <td><?php echo $row["ItemName"]; ?></td>
                        <td><?php echo $row["OrderDate"]; ?></td>
                        <td><?php echo $row["Quantity"]; ?></td>
                        <td><?php echo $row["LineTotal"]; ?></td>
                    </tr>
                <?php } ?>
            </table>
        </section>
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
