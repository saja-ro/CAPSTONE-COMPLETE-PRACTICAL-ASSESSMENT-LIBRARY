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

        $list_result = mysqli_query($conn, "SELECT * FROM Reservations WHERE CustomerID = '$customer_id' ORDER BY ReservationDate");

        while ($row = mysqli_fetch_assoc($list_result)) {
            $item_id = $row["TableID"];
            $item_result = mysqli_query($conn, "SELECT TableName FROM RestaurantTables WHERE TableID = '$item_id'");
            $item = mysqli_fetch_assoc($item_result);
            $row["ItemName"] = $item["TableName"];
            $rows[] = $row;
        }

        if (count($rows) == 0) {
            $message = "No records found for this customer.";
        }
    }
}
?>
<!-- Header, menu and footer are the same as reserve.html -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>[Business name] - Reserve</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="logo">Logo</div>
        <h1>[Business name]</h1>
    </header>
    <nav>
        <a href="reserve.html">Home</a>
        <a href="reserve.html#list" class="active">Reserve</a>
        <a href="reservations.php">Reservations</a>
        <a href="contact.html">Contact</a>
    </nav>
    <main>
        <div class="row">
            <div class="w50">
                <section>
                    <h2>Find Reservations</h2>
                    <form action="reservations.php" method="POST">
                        <label for="customer_id">Customer ID</label>
                        <input type="number" id="customer_id" name="customer_id" min="1" required>
                        <button type="submit">Show</button>
                    </form>
                </section>
            </div>
            <div class="w50">
                <section>
                    <h2>Reservations</h2>
                    <p>Shows every reservation for one customer.</p>
                </section>
            </div>
        </div>
        <section>
            <h2>Reservations for: <?php echo $person_name; ?></h2>
            <p class="message-error"><?php echo $message; ?></p>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Table</th>
                    <th>TableName</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>People</th>
                </tr>
                <?php foreach ($rows as $row) { ?>
                    <tr>
                        <td><?php echo $row["ReservationID"]; ?></td>
                        <td><?php echo $row["TableID"]; ?></td>
                        <td><?php echo $row["ItemName"]; ?></td>
                        <td><?php echo $row["ReservationDate"]; ?></td>
                        <td><?php echo $row["ReservationTime"]; ?></td>
                        <td><?php echo $row["PartySize"]; ?></td>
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
