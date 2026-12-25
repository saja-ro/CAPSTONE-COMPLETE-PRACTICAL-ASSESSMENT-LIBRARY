<?php
$conn = mysqli_connect("localhost", "root", "", "booksandstationery_db");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
