<?php
session_start();

// 🔐 Check login
if (!isset($_SESSION['Customer_id'])) {
    header("Location: login.php");
    exit();
}

$Customer_id = $_SESSION['Customer_id'];

// 🔗 DB connection
$conn = mysqli_connect("localhost", "root", "", "medplus_final");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// 📦 Fetch orders
$query = "SELECT * FROM orders WHERE Customer_id = '$Customer_id' ORDER BY order_date DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Orders - MediCare</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg bg-white shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold text-success" href="index.php">MediCare</a>
    <div class="ms-auto">
      <a href="index.php" class="text-dark text-decoration-none me-3">Home</a> 
      <a href="account.php" class="text-dark text-decoration-none">My Account</a>
    </div>
  </div>
</nav>

<div class="container py-5">
  <h4 class="fw-semibold mb-4">My Orders</h4>

  <?php if(mysqli_num_rows($result) > 0) { ?>

    <?php while($order = mysqli_fetch_assoc($result)) { 
        $order_id = $order['id'];

        // 🔹 Fetch order items with COALESCE and safe join
        $item_query = "
            SELECT oi.*, COALESCE(m.name, h.name, a.name) AS product_name, oi.product_type
            FROM order_items oi
            LEFT JOIN medicines m ON oi.product_type='medicine' AND oi.medicine_id = m.id
            LEFT JOIN healthcare_products h ON oi.product_type='healthcare' AND oi.medicine_id = h.id
            LEFT JOIN ayurveda_products a ON oi.product_type='ayurveda' AND oi.medicine_id = a.id 
            WHERE oi.order_id = '$order_id'
        ";
        $item_result = mysqli_query($conn, $item_query);

        if(!$item_result){
            echo "<p class='text-danger'>Error fetching items: " . mysqli_error($conn) . "</p>";
            continue; // skip this order if query fails
        }
    ?>

      <!-- ORDER CARD -->
      <div class="card shadow-sm mb-4">
        <div class="card-body">

          <!-- Order Header -->
          <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
              <h6 class="mb-1">Order #<?php echo $order['id']; ?></h6>
              <small class="text-muted">
                Placed on <?php echo date("d M Y", strtotime($order['order_date'])); ?>
              </small>
            </div>
          </div>

          <hr>

          <!-- Items -->
          <?php if(mysqli_num_rows($item_result) > 0) { ?>

            <?php while($item = mysqli_fetch_assoc($item_result)) { ?>
              <div class="row align-items-center mb-2">
                <div class="col-md-8">
                  <p class="mb-1 fw-semibold"><?php echo $item['product_name']; ?></p>
                  <small class="text-muted d-block">Qty: <?php echo $item['quantity']; ?></small>

                  <!-- 🔥 View Details Button -->
                  <?php if($item['product_type'] == 'medicine') { ?>
                    <a href="product-details.php?id=<?php echo $item['medicine_id']; ?>" 
                       class="btn btn-sm btn-outline-success mt-2">
                       View Details
                    </a>
                  <?php } else { ?>
                    <a href="healthcareproducts-details.php?id=<?php echo $item['medicine_id']; ?>" 
                       class="btn btn-sm btn-outline-success mt-2">
                       View Details
                    </a>
                  <?php } ?>

                </div>

                <div class="col-md-4 text-md-end">
                  ₹<?php echo $item['price']; ?>
                </div>
              </div>
            <?php } ?>

          <?php } else { ?>
            <p class="text-muted">No items found</p>
          <?php } ?>

          <hr>

          <!-- Total -->
          <div class="d-flex justify-content-end">
            <h6 class="mb-0">Total: ₹<?php echo $order['total_amount']; ?></h6>
          </div>

        </div>
      </div>

    <?php } ?>

  <?php } else { ?>
    <p class="text-muted">No orders found</p>
  <?php } ?>

</div>

<!-- FOOTER -->
<footer class="bg-white text-center py-3 shadow-sm mt-5">
  <small class="text-muted">© 2026 MediCare. All rights reserved.</small>
</footer>

</body>
</html>