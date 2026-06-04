<?php
include("../../includes/admin_auth.php");
include("../../includes/db_connect.php");
include("../../includes/header.php");

if(!isset($_GET['id'])){
    header("Location: manage_stock.php");
    exit();
}

$id = $_GET['id'];

$query = "SELECT * FROM medicines WHERE id='$id'";
$result = mysqli_query($conn, $query);
$medicine = mysqli_fetch_assoc($result);

if(isset($_POST['update_stock'])){
    
    $new_stock = $_POST['stock'];
    
    $update = "UPDATE medicines 
               SET stock='$new_stock' 
               WHERE id='$id'";
               
    mysqli_query($conn, $update);
    
    header("Location: manage_stock.php");
    exit();
}
?>

<div class="container-fluid">
<div class="row">

<?php include("../../includes/sidebar.php"); ?>

<div class="col-md-10 content">

<h3 class="mb-4">Update Stock</h3>

<div class="card p-4 shadow-sm">

<form method="POST">

<div class="mb-3">
<label>Medicine Name</label>
<input type="text" class="form-control" 
value="<?php echo $medicine['name']; ?>" readonly>
</div>

<div class="mb-3">
<label>Current Stock</label>
<input type="number" class="form-control" 
name="stock" 
value="<?php echo $medicine['stock']; ?>" required>
</div>

<button type="submit" name="update_stock" 
class="btn btn-success">Update Stock</button>

<a href="manage_stock.php" 
class="btn btn-secondary">Back</a>

</form>

</div>

</div>
</div>
</div>

<?php include("../../includes/footer.php"); ?>