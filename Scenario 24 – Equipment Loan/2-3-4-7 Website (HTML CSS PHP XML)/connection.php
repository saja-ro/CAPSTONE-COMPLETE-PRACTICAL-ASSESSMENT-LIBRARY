<?php
$conn = mysqli_connect("localhost", "root", "", "equipmentloan_db");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
