<?php
$conn = mysqli_connect("localhost", "root", "", "eventtickets_db");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
