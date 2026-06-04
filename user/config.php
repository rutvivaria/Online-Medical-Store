<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "medplus_store_test";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
//echo "Database connected successfully"; // use only for testing
?>