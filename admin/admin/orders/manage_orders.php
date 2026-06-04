<?php
include("../../includes/admin_auth.php");
include("../../includes/db_connect.php");
include("../../includes/header.php");

$query = "SELECT * FROM orders ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>

<div class="container-fluid">
<div class="row">

<?php include("../../includes/sidebar.php"); ?>

<div class="col-md-10 content">

<h3 class="mb-4">Manage Orders</h3>

<div class="card p-3 shadow-sm">
<div class="table-responsive">

<table class="table table-hover align-middle">
<thead class="table-dark">
<tr>
<th>ID</th>
<th>Customer</th>
<th>Phone</th>
<th>Total Amount</th>
<th>Order Date</th>
<th>Action</th>
</tr>
</thead>

<tbody>

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['customer_name']; ?></td>
<td><?php echo $row['phone']; ?></td>
<td>₹ <?php echo $row['total_amount']; ?></td>
<td><?php echo $row['order_date']; ?></td>

<td>
<a href="view_order.php?id=<?php echo $row['id']; ?>" 
class="btn btn-sm btn-dark">
View
</a>
</td>
</tr>

<?php } ?>

<?php if(mysqli_num_rows($result) == 0) { ?>
<tr>
<td colspan="6" class="text-center text-muted">
No Orders Found
</td>
</tr>
<?php } ?>

</tbody>
</table>

</div>
</div>

</div>
</div>
</div>

<?php include("../../includes/footer.php"); ?>