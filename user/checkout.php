<?php
session_start();
include('../config/db.php');

// 🔐 Check login
if(!isset($_SESSION['Customer_id'])){
    header("Location: login.php");
    exit();
}

$Customer_id = $_SESSION['Customer_id'];
$total = 0;
$cart_items = [];
$buy_now = false;

// 🛒 Fetch items: "Buy Now" or full cart
if(isset($_GET['buy_now'])){
    // Buy Now uses the cart row itself
    $cart_id = intval($_GET['buy_now']);

    $cart_query = mysqli_query($conn, "SELECT * FROM cart WHERE id='$cart_id' AND user_id='$Customer_id'");
    if(!$cart_query || mysqli_num_rows($cart_query) == 0){
        die("Product not found in your cart");
    }

    $row = mysqli_fetch_assoc($cart_query);

    $cart_items[] = [
        'medicine_id' => $row['medicine_id'],
        'medicine_name' => $row['medicine_name'],
        'price' => $row['price'],
        'quantity' => $row['quantity'],
        'type' => $row['type']
    ];

    $total = $row['price'] * $row['quantity'];
    $buy_now = true;
} else {
    // Full cart checkout
    $cart_query = mysqli_query($conn, "SELECT * FROM cart WHERE user_id='$Customer_id'");
    while($row = mysqli_fetch_assoc($cart_query)){
        $cart_items[] = $row;
        $total += $row['price'] * $row['quantity'];
    }
}

// 📦 Place Order
if(isset($_POST['place_order'])){
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    // Insert order
    $order_insert = mysqli_query($conn, "INSERT INTO orders 
        (Customer_id, customer_name, address, phone, total_amount) 
        VALUES ('$Customer_id','$name','$address','$phone','$total')");

    if(!$order_insert) die("Order Error: " . mysqli_error($conn));

    $order_id = mysqli_insert_id($conn);

    // Insert order items
    foreach($cart_items as $item){
        $medicine_id = $item['medicine_id'];
        $qty = $item['quantity'];
        $price = $item['price'];
        $type = $item['type'];

        $item_insert = mysqli_query($conn, "INSERT INTO order_items
            (order_id, medicine_id, quantity, price, product_type)
            VALUES ('$order_id','$medicine_id','$qty','$price','$type')");

        if(!$item_insert) die("Item Error: " . mysqli_error($conn));
    }

    // Clear cart only if full cart checkout
    if(!$buy_now){
        mysqli_query($conn,"DELETE FROM cart WHERE user_id='$Customer_id'");
    }

    $order_success = true;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Checkout - MediCare</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg bg-white shadow-sm">
<div class="container">
    <a class="navbar-brand fw-bold text-success" href="index.php">MedCare</a>
</div>
</nav>

<div class="container py-5">

<h4 class="fw-semibold mb-4">Checkout</h4>

<?php if(isset($order_success)){ ?>

    <div class="alert alert-success text-center">
        🎉 Order placed successfully! Thank you for shopping with MedCare.
    </div>

    <a href="index.php" class="btn btn-success mt-3">Continue Shopping</a>

<?php } else { ?>

<div class="row g-4">

    <!-- Billing Details -->
    <div class="col-md-7">
        <div class="card shadow-sm p-4">
            <h6 class="fw-semibold mb-3">Billing Details</h6>

            <form method="POST">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Mobile Number</label>
                        <input type="tel" name="phone" class="form-control" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Delivery Address</label>
                    <textarea name="address" class="form-control" rows="3" required></textarea>
                </div>
        </div>
    </div>

    <!-- Order Summary -->
    <div class="col-md-5">
        <div class="card shadow-sm p-4">
            <h6 class="fw-semibold mb-3">Order Summary</h6>

            <?php foreach($cart_items as $item){ ?>
                <div class="d-flex justify-content-between mb-2">
                    <span><?php echo $item['medicine_name']; ?> (x<?php echo $item['quantity']; ?>)</span>
                    <span>₹<?php echo $item['price'] * $item['quantity']; ?></span>
                </div>
            <?php } ?>

            <hr>
            <div class="d-flex justify-content-between mb-2">
                <span>Subtotal</span>
                <span>₹<?php echo $total; ?></span>
            </div>

            <div class="d-flex justify-content-between mb-3">
                <span>Delivery</span>
                <span>Free</span>
            </div>

            <hr>
            <div class="d-flex justify-content-between fw-bold mb-4">
                <span>Total</span>
                <span>₹<?php echo $total; ?></span>
            </div>

            <div class="d-grid">
                <button type="submit" name="place_order" class="btn btn-success">Place Order</button>
            </div>
            </form>
        </div>
    </div>

</div>

<?php } ?>

</div>

<!-- FOOTER -->
<footer class="bg-white text-center py-3 shadow-sm mt-5">
<small class="text-muted">© 2026 MedCare. All rights reserved.</small>
</footer>

</body>
</html>