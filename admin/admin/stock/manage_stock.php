<?php
include("../../includes/admin_auth.php");
include("../../includes/db_connect.php");
include("../../includes/header.php");

$query = "SELECT m.*, c.category_name 
          FROM medicines m
          LEFT JOIN categories c 
          ON m.category_id = c.category_id
          ORDER BY m.id DESC";

$result = mysqli_query($conn, $query);
?>

<div class="container-fluid">
<div class="row">

<?php include("../../includes/sidebar.php"); ?>

<div class="col-md-10 content">

<h3 class="mb-4">Stock Management</h3>

<div class="card p-3 shadow-sm">
<div class="table-responsive">

<table class="table table-bordered align-middle">
<thead class="table-dark">
<tr>
<th>ID</th>
<th>Medicine</th>
<th>Category</th>
<th>Stock</th>
<th>Expiry Date</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>

<tbody>

<?php 
while($row = mysqli_fetch_assoc($result)) {

$today = date("Y-m-d");

if($row['stock'] == 0){
    $status = "<span class='badge bg-danger'>Out of Stock</span>";
}
elseif($row['stock'] <= 10){
    $status = "<span class='badge bg-warning'>Low Stock</span>";
}
elseif($row['expiry_date'] < $today){
    $status = "<span class='badge bg-dark'>Expired</span>";
}
else{
    $status = "<span class='badge bg-success'>In Stock</span>";
}
?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['category_name']; ?></td>
<td><?php echo $row['stock']; ?></td>
<td><?php echo $row['expiry_date']; ?></td>
<td><?php echo $status; ?></td>
<td>
<a href="update_stock.php?id=<?php echo $row['id']; ?>" 
class="btn btn-sm btn-primary">Update</a>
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