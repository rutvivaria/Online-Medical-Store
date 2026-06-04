   <?php
include("../includes/admin_auth.php");
include("../includes/db_connect.php");
include("../includes/header.php");

/* ===============================
   MAIN COUNTS
================================ */
$total_medicines = mysqli_fetch_assoc(mysqli_query($conn, 
"SELECT COUNT(*) as total FROM medicines"))['total'];

$total_customers = mysqli_fetch_assoc(mysqli_query($conn, 
"SELECT COUNT(*) as total FROM customer"))['total'];

$total_orders = mysqli_fetch_assoc(mysqli_query($conn, 
"SELECT COUNT(*) as total FROM orders"))['total'];

$total_revenue = mysqli_fetch_assoc(mysqli_query($conn, 
"SELECT SUM(total_amount) as total FROM orders"))['total'];

/* ===============================
   ALERT COUNTS
================================ */
$low_stock = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) as total FROM medicines WHERE stock < 10"))['total'];

$expired = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) as total FROM medicines WHERE expiry_date < CURDATE()"))['total'];

$near_expiry = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) as total FROM medicines 
 WHERE expiry_date BETWEEN CURDATE() 
 AND DATE_ADD(CURDATE(), INTERVAL 30 DAY)"))['total'];

/* ===============================
   RECENT DATA
================================ */
$recent_orders = mysqli_query($conn,
"SELECT * FROM orders ORDER BY id DESC LIMIT 5");

$recent_medicines = mysqli_query($conn,
"SELECT * FROM medicines ORDER BY id DESC LIMIT 5");
?>

<div class="container-fluid">
<div class="row">

<?php include("../includes/sidebar.php"); ?>

<div class="col-md-10 content">

<!-- Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>Dashboard</h3>
    <div>
        Welcome, <strong><?php echo $_SESSION['admin_username']; ?></strong>
    </div>
</div>

<!-- MAIN CARDS -->
<div class="row g-4 mb-4">

<div class="col-md-3">
<div class="card p-4 text-white bg-primary">
<div class="d-flex justify-content-between">
<div>
<h6>Total Medicines</h6>
<h3><?php echo $total_medicines; ?></h3>
</div>
<i class="bi bi-capsule-pill fs-1"></i>
</div>
</div>
</div>

<div class="col-md-3">
<div class="card p-4 text-white bg-success">
<div class="d-flex justify-content-between">
<div>
<h6>Total Customers</h6>
<h3><?php echo $total_customers; ?></h3>
</div>
<i class="bi bi-people fs-1"></i>
</div>
</div>
</div>

<div class="col-md-3">
<div class="card p-4 text-white bg-warning">
<div class="d-flex justify-content-between">
<div>
<h6>Total Orders</h6>
<h3><?php echo $total_orders; ?></h3>
</div>
<i class="bi bi-cart-check fs-1"></i>
</div>
</div>
</div>

<div class="col-md-3">
<div class="card p-4 text-white bg-danger">
<div class="d-flex justify-content-between">
<div>
<h6>Total Revenue</h6>
<h3>₹ <?php echo $total_revenue ? $total_revenue : 0; ?></h3>
</div>
<i class="bi bi-currency-rupee fs-1"></i>
</div>
</div>
</div>

</div>

<!-- ALERT SECTION -->
<div class="row g-4 mb-4">

<div class="col-md-4">
<a href="medicines/manage_medicine.php" class="text-decoration-none">
<div class="card p-4 bg-danger text-white shadow-sm">
<h6>Expired Medicines</h6>
<h3><?php echo $expired; ?></h3>
</div>
</a>
</div>

<div class="col-md-4">
<a href="medicines/manage_medicine.php" class="text-decoration-none">
<div class="card p-4 bg-warning text-dark shadow-sm">
<h6>Near Expiry (30 Days)</h6>
<h3><?php echo $near_expiry; ?></h3>
</div>
</a>
</div>

<div class="col-md-4">
<a href="medicines/manage_medicine.php" class="text-decoration-none">
<div class="card p-4 bg-info text-white shadow-sm">
<h6>Low Stock (&lt; 10)</h6>
<h3><?php echo $low_stock; ?></h3>
</div>
</a>
</div>

</div>

<!-- RECENT DATA -->
<div class="row">

<!-- Recent Orders -->
<div class="col-md-6">
<div class="card p-3 shadow-sm">
<h5 class="mb-3">Recent Orders</h5>
<table class="table table-sm">
<thead class="table-light">
<tr>
<th>ID</th>
<th>Total</th>
<th>Date</th>
</tr>
</thead>
<tbody>

<?php while($order = mysqli_fetch_assoc($recent_orders)) { ?>
<tr>
<td><?php echo $order['id']; ?></td>
<td>₹ <?php echo $order['total_amount']; ?></td>
<td><?php echo $order['order_date']; ?></td>
</tr>
<?php } ?>

<?php if(mysqli_num_rows($recent_orders) == 0) { ?>
<tr><td colspan="3" class="text-center text-muted">No Orders Found</td></tr>
<?php } ?>

</tbody>
</table>
</div>
</div>

<!-- Recent Medicines -->
<div class="col-md-6">
<div class="card p-3 shadow-sm">
<h5 class="mb-3">Recently Added Medicines</h5>
<table class="table table-sm">
<thead class="table-light">
<tr>
<th>ID</th>
<th>Name</th>
<th>Stock</th>
</tr>
</thead>
<tbody>

<?php while($med = mysqli_fetch_assoc($recent_medicines)) { ?>
<tr>
<td><?php echo $med['id']; ?></td>
<td><?php echo $med['name']; ?></td>
<td><?php echo $med['stock']; ?></td>
</tr>
<?php } ?>

<?php if(mysqli_num_rows($recent_medicines) == 0) { ?>
<tr><td colspan="3" class="text-center text-muted">No Medicines Found</td></tr>
<?php } ?>

</tbody>
</table>
</div>
</div>

</div>

</div>
</div>
</div>

<?php include("../includes/footer.php"); ?>