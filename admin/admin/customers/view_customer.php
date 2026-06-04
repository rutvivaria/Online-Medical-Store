<?php
include("../../includes/admin_auth.php");
include("../../includes/db_connect.php");
include("../../includes/header.php");

if(!isset($_GET['id'])){
    header("Location: manage_customers.php");
    exit();
}

$id = $_GET['id'];

$query = "SELECT * FROM customer WHERE Customer_id='$id'";
$result = mysqli_query($conn, $query);
$customer = mysqli_fetch_assoc($result);

if(!$customer){
    header("Location: manage_customers.php");
    exit();
}
?>

<div class="container-fluid">
<div class="row">

<?php include("../../includes/sidebar.php"); ?>

<div class="col-md-10 content">

<h3 class="mb-4">Customer Details</h3>

<div class="card p-4 shadow-sm">

<p><strong>ID:</strong> <?php echo $customer['Customer_id']; ?></p>
<p><strong>Name:</strong> <?php echo $customer['first_name']." ".$customer['last_name']; ?></p>
<p><strong>Username:</strong> <?php echo $customer['username']; ?></p>
<p><strong>Email:</strong> <?php echo $customer['Email']; ?></p>
<p><strong>Phone:</strong> <?php echo $customer['Phone_number']; ?></p>
<p><strong>Address:</strong> <?php echo $customer['Address']; ?></p>

<a href="manage_customers.php" class="btn btn-secondary mt-3">Back</a>

</div>

</div>
</div>
</div>

<?php include("../../includes/footer.php"); ?>