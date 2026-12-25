<?php
// 1. DATABASE CONNECTION
// WRITE YOUR DATABASE USERNAME HERE
$username = "root";
// WRITE YOUR DATABASE PASSWORD HERE
$password = "";
// WRITE YOUR DATABASE NAME HERE
$database = "DATABASE_NAME";

mysqli_report(MYSQLI_REPORT_OFF); // Use my own error message
$conn = mysqli_connect("localhost", $username, $password, $database);
$message = "";

if ($conn == false) {
  die("Error: no connection to the database.");
}
?>
