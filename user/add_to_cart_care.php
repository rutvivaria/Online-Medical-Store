<?php
session_start();
include('../config/db.php');

// Check if user is logged in
if(!isset($_SESSION['Customer_id'])){
    header("Location: login.php");
    exit();
}

$Customer_id = $_SESSION['Customer_id'];

// Get product ID from URL
$healthcare_id = $_GET['id'];

// Fetch product details from healthcare_products table
$query = mysqli_query($conn, "SELECT * FROM healthcare_products WHERE id = '$healthcare_id'");
$product = mysqli_fetch_assoc($query);

// If product exists, insert into cart

    $name = $product['name'];
    $price = $product['price'];

    mysqli_query($conn, "INSERT INTO cart 
        (user_id, medicine_id, medicine_name, price, quantity, type) 
        VALUES ('$Customer_id', '$healthcare_id', '$name', '$price', 1, 'healthcare')");


// Redirect to cart
header("Location: cart.php");
exit();
?>