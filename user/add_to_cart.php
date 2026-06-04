<?php
session_start();
include('../config/db.php');

if(!isset($_SESSION['Customer_id'])){
header("Location: login.php");
exit();
}

$Customer_id = $_SESSION['Customer_id'];

$medicine_id = $_GET['id'];

$query = mysqli_query($conn, "SELECT * FROM medicines WHERE id = '$medicine_id'");
$product = mysqli_fetch_assoc($query);

$name = $product['name'];
$price = $product['price'];

mysqli_query($conn, "INSERT INTO cart 
(user_id, medicine_id, medicine_name, price, quantity, type) 
VALUES ('$Customer_id', '$medicine_id', '$name', '$price', 1, 'medicine')");

header("Location: cart.php");
exit();
?>