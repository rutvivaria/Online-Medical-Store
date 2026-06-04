<?php
include("../../includes/admin_auth.php");
include("../../includes/db_connect.php");
include("../../includes/header.php");

$query = "SELECT * FROM customer ORDER BY Customer_id DESC";
$result = mysqli_query($conn, $query);
?>

<div class="container-fluid">
<div class="row">

<?php include("../../includes/sidebar.php"); ?>

<div class="col-md-10 content">

<h3 class="mb-4">Manage Customers</h3>

<div class="card p-3 shadow-sm">
<div class="table-responsive">

<table class="table table-bordered table-hover align-middle">
<thead class="table-dark">
<tr>
<th>ID</th>
<th>Name</th>
<th>Username</th>
<th>Email</th>
<th>Phone</th>
<th>Action</th>
</tr>
</thead>

<tbody>

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<tr>
<td><?php echo $row['Customer_id']; ?></td>
<td><?php echo $row['first_name']." ".$row['last_name']; ?></td>
<td><?php echo $row['username']; ?></td>
<td><?php echo $row['Email']; ?></td>
<td><?php echo $row['Phone_number']; ?></td>

<td>
<a href="view_customer.php?id=<?php echo $row['Customer_id']; ?>" 
class="btn btn-sm btn-info">View</a>

<a href="delete_customer.php?id=<?php echo $row['Customer_id']; ?>" 
class="btn btn-sm btn-danger"
onclick="return confirm('Are you sure?')">Delete</a>
</td>
</tr>

<?php } ?>

<?php if(mysqli_num_rows($result) == 0) { ?>
<tr>
<td colspan="6" class="text-center text-muted">
No Customers Found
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