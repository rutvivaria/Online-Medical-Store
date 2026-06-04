<?php
session_start();
include('../config/db.php');

if(!isset($_SESSION['Customer_id'])){
    header("Location: login.php");
    exit();
}

$Customer_id = $_SESSION['Customer_id'];

// ❌ Remove item
if(isset($_GET['remove'])) {
    $id = intval($_GET['remove']);
    mysqli_query($conn, "DELETE FROM cart WHERE id='$id' AND user_id='$Customer_id'");
    header("Location: cart.php");
    exit();
}

// 🔄 Update cart OR proceed to checkout
if(isset($_POST['update_cart']) || isset($_POST['checkout'])){
    if(isset($_POST['quantity'])){
        foreach($_POST['quantity'] as $cart_id => $qty){
            $qty = (int)$qty;
            if($qty > 0){
                mysqli_query($conn,
                    "UPDATE cart SET quantity='$qty' WHERE id='$cart_id' AND user_id='$Customer_id'");
            }
        }
    }

    // 👉 Checkout button
    if(isset($_POST['checkout'])){
        header("Location: checkout.php");
        exit();
    }

    header("Location: cart.php");
    exit();
}

// 🛒 Fetch cart items
$result = mysqli_query($conn, "SELECT * FROM cart WHERE user_id='$Customer_id'");
$total = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cart - MediCare</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg bg-white shadow-sm">
<div class="container">
<a class="navbar-brand fw-bold text-success" href="index.php">MedCare</a>

<div class="ms-auto">
<a href="index.php" class="me-3 text-dark text-decoration-none">Home</a>
<a href="account.php" class="me-3 text-dark text-decoration-none">Account</a>
<a href="cart.php" class="text-success fw-semibold text-decoration-none">Cart</a>
</div>
</div>
</nav>

<!-- CART SECTION -->
<div class="container py-5">
<h4 class="fw-semibold mb-4">Your Shopping Cart</h4>

<div class="card shadow-sm">
<div class="card-body">

<form method="POST">

<div class="table-responsive">
<table class="table align-middle">

<thead>
<tr>
<th>Product</th>
<th>Type</th>
<th>Price</th>
<th>Quantity</th>
<th>Total</th>
<th></th>
</tr>
</thead>

<tbody>

<?php
while($row = mysqli_fetch_assoc($result)) {
    $item_total = $row['price'] * $row['quantity'];
    $total += $item_total;
?>

<tr>
<td><?php echo $row['medicine_name']; ?></td>
<td><?php echo ucfirst($row['type']); ?></td>
<td>₹<?php echo $row['price']; ?></td>
<td>
<input type="number" name="quantity[<?php echo $row['id']; ?>]" 
       value="<?php echo $row['quantity']; ?>" class="form-control" style="width:80px;" min="1">
</td>
<td>₹<?php echo $item_total; ?></td>
<td>
<a href="cart.php?remove=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger">
Remove
</a>

<!-- ✅ FIXED: Pass product id, not cart id -->
<a href="checkout.php?buy_now=<?php echo $row['id']; ?>&type=<?php echo $row['type']; ?>" 
   class="btn btn-sm btn-success mt-1">Order This</a>
</td>
</tr>

<?php } ?>

</tbody>
</table>
</div>

<!-- Buttons -->
<div class="text-end mt-3">
<button type="submit" name="update_cart" class="btn btn-primary">
Update Cart
</button>

<button type="submit" name="checkout" class="btn btn-success ms-2">
Proceed to Checkout
</button>
</div>

<!-- Total -->
<div class="text-end mt-4">
<h5>Total: <span class="text-success">₹<?php echo $total; ?></span></h5>
</div>

</form>

</div>
</div>
</div>

<!-- FOOTER -->
<footer class="bg-white text-center py-3 shadow-sm">
<small class="text-muted">© 2026 MedCare. All rights reserved.</small>
</footer>

</body>
</html>