<?php
session_start();
include('../config/db.php');

if(!isset($_SESSION['Customer_id'])){
    header("Location: login.php");
    exit();
}

$Customer_id = $_SESSION['Customer_id'];

// Fetch user
$user_query = mysqli_query($conn,"SELECT * FROM customer WHERE Customer_id='$Customer_id'");
$user = mysqli_fetch_assoc($user_query);

// Orders count
$order_query = mysqli_query($conn,"SELECT COUNT(*) as total_orders FROM orders WHERE Customer_id='$Customer_id'");
$order_data = mysqli_fetch_assoc($order_query);

// Cart count
$cart_query = mysqli_query($conn,"SELECT COUNT(*) as total_cart FROM cart WHERE user_id='$Customer_id'");
$cart_data = mysqli_fetch_assoc($cart_query);

// 🔥 UPDATE PROFILE
if(isset($_POST['update_profile'])){

    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['Email'];
    $phone = $_POST['Phone_number'];
    $address = $_POST['Address'];

    $profile_pic_name = $_FILES['profile_pic']['name'];
    $temp_name = $_FILES['profile_pic']['tmp_name'];

    if(!empty($profile_pic_name)){
        $upload_path = "uploads/" . $profile_pic_name;
        move_uploaded_file($temp_name, $upload_path);

        $update_query = mysqli_query($conn, "
            UPDATE customer SET 
            first_name='$first_name',
            last_name='$last_name',
            Email='$email',
            Phone_number='$phone',
            Address='$address',
            profile_pic='$upload_path'
            WHERE Customer_id='$Customer_id'
        ");
    } else {
        $update_query = mysqli_query($conn, "
            UPDATE customer SET 
            first_name='$first_name',
            last_name='$last_name',
            Email='$email',
            Phone_number='$phone',
            Address='$address'
            WHERE Customer_id='$Customer_id'
        ");
    }

    if($update_query){
        echo "<script>alert('Profile Updated Successfully'); window.location='account.php';</script>";
    } else {
        echo "<script>alert('Update Failed');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Account - MediCare</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg bg-white shadow-sm">
<div class="container">
<a class="navbar-brand fw-bold text-success" href="index.php">MedCare</a>

<div class="ms-auto">
<a href="index.php" class="me-3 text-dark text-decoration-none">Home</a>
<a href="orders.php" class="me-3 text-dark text-decoration-none">Orders</a>
<a href="logout.php" class="text-danger text-decoration-none">Logout</a>
</div>
</div>
</nav>

<div class="container py-5">

<h4 class="fw-semibold mb-4">My Account</h4>

<div class="row g-4">

<!-- PROFILE CARD -->
<div class="col-md-4">
<div class="card shadow-sm text-center p-4">

<img src="<?php echo !empty($user['profile_pic']) ? $user['profile_pic'] : 'assets/images/icons/user.png'; ?>"
class="rounded-circle mb-3 mx-auto"
width="100" height="100"
style="object-fit: cover;">

<h5 class="fw-semibold">
<?php echo $user['first_name']." ".$user['last_name']; ?>
</h5>

<p class="text-muted mb-1"><?php echo $user['Email']; ?></p>
<p class="text-muted"><?php echo $user['Phone_number']; ?></p>

<a href="?edit=1" class="btn btn-outline-success btn-sm mt-2">
Edit Profile
</a>

</div>

<!-- 🔥 EDIT FORM -->
<?php if(isset($_GET['edit'])) { ?>

<div class="card shadow-sm p-4 mt-3">
<h6 class="fw-semibold mb-3">Edit Profile</h6>

<form method="POST" enctype="multipart/form-data">
    <div class="mb-3">
<label class="form-label">Profile Picture</label>
<input type="file" name="profile_pic" class="form-control">
</div>

<div class="mb-2">
<input type="text" name="first_name" class="form-control"
value="<?php echo $user['first_name']; ?>" placeholder="First Name" required>
</div>

<div class="mb-2">
<input type="text" name="last_name" class="form-control"
value="<?php echo $user['last_name']; ?>" placeholder="Last Name" required>
</div>

<div class="mb-2">
<input type="email" name="Email" class="form-control"
value="<?php echo $user['Email']; ?>" placeholder="Email" required>
</div>

<div class="mb-2">
<input type="text" name="Phone_number" class="form-control"
value="<?php echo $user['Phone_number']; ?>" placeholder="Phone" required>
</div>

<div class="mb-3">
<textarea name="Address" class="form-control" placeholder="Address"><?php echo $user['Address']; ?></textarea>
</div>

<div class="d-flex gap-2">
<button type="submit" name="update_profile" class="btn btn-success btn-sm">
Update
</button>

<a href="account.php" class="btn btn-secondary btn-sm">
Cancel
</a>
</div>

</form>
</div>

<?php } ?>

</div>

<!-- ACCOUNT DETAILS -->
<div class="col-md-8">
<div class="card shadow-sm p-4">

<h6 class="fw-semibold mb-3">Account Overview</h6>

<div class="row text-center mb-4">

<div class="col-md-6">
<div class="p-3 border rounded">
<h5 class="text-success mb-1">
<?php echo $order_data['total_orders']; ?>
</h5>
<small class="text-muted">Total Orders</small>
</div>
</div>

<div class="col-md-6">
<div class="p-3 border rounded">
<h5 class="text-success mb-1">
<?php echo $cart_data['total_cart']; ?>
</h5>
<small class="text-muted">Items in Cart</small>
</div>
</div>

</div>

<h6 class="fw-semibold mb-3">Quick Actions</h6>

<div class="d-flex gap-3 flex-wrap">
<a href="orders.php" class="btn btn-success btn-sm">
View Orders
</a>

<a href="cart.php" class="btn btn-outline-success btn-sm">
View Cart
</a>
</div>

</div>
</div>

</div>

</div>

<!-- FOOTER -->
<footer class="bg-white text-center py-3 shadow-sm mt-5">
<small class="text-muted">© 2026 MediCare. All rights reserved.</small>
</footer>

</body>
</html>