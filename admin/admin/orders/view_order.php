<?php
include("../../includes/admin_auth.php");
include("../../includes/db_connect.php");
include("../../includes/header.php");

if(!isset($_GET['id'])) {
    header("Location: manage_orders.php");
    exit();
}

$order_id = $_GET['id'];

/* =========================
   FETCH ORDER INFO
========================= */
$order_query = "SELECT * FROM orders WHERE id = '$order_id'";
$order_result = mysqli_query($conn, $order_query);
$order = mysqli_fetch_assoc($order_result);

if(!$order) {
    header("Location: manage_orders.php");
    exit();
}

/* =========================
   FETCH ORDER ITEMS
========================= */
$items_query = "SELECT oi.*, m.name 
                FROM order_items oi
                LEFT JOIN medicines m ON oi.medicine_id = m.id
                WHERE oi.order_id = '$order_id'";

$items_result = mysqli_query($conn, $items_query);
?>

<div class="container-fluid">
<div class="row">

<?php include("../../includes/sidebar.php"); ?>

<div class="col-md-10 content">

<h3 class="mb-4">Order Details</h3>

<!-- Order Info -->
<div class="card p-4 shadow-sm mb-4">

<p><strong>Order ID:</strong> <?php echo $order['id']; ?></p>
<p><strong>Customer Name:</strong> <?php echo $order['customer_name']; ?></p>
<p><strong>Phone:</strong> <?php echo $order['phone']; ?></p>
<p><strong>Address:</strong> <?php echo $order['address']; ?></p>
<p><strong>Total Amount:</strong> ₹ <?php echo $order['total_amount']; ?></p>
<p><strong>Order Date:</strong> <?php echo $order['order_date']; ?></p>

</div>

<!-- Order Items -->
<div class="card p-3 shadow-sm">
<h5>Ordered Products</h5>

<table class="table table-bordered">
<thead class="table-light">
<tr>
<th>Product</th>
<th>Type</th>
<th>Quantity</th>
<th>Price</th>
<th>Subtotal</th>
</tr>
</thead>

<tbody>

<?php 
$total = 0;
while($item = mysqli_fetch_assoc($items_result)) { 
$subtotal = $item['quantity'] * $item['price'];
$total += $subtotal;
?>

<tr>
<td><?php echo $item['name']; ?></td>
<td><?php echo ucfirst($item['product_type']); ?></td>
<td><?php echo $item['quantity']; ?></td>
<td>₹ <?php echo $item['price']; ?></td>
<td>₹ <?php echo $subtotal; ?></td>
</tr>

<?php } ?>

<?php if(mysqli_num_rows($items_result) == 0) { ?>
<tr>
<td colspan="5" class="text-center text-muted">
No Items Found
</td>
</tr>
<?php } ?>

</tbody>
</table>

</div>

<a href="manage_orders.php" class="btn btn-secondary mt-3">
Back
</a>

</div>
</div>
</div>

<?php include("../../includes/footer.php"); ?>