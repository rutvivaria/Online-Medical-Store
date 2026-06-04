<?php
$conn = mysqli_connect("localhost", "root", "", "medplus_final");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>