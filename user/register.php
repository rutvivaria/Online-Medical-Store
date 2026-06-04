<?php
include('../config/db.php');

if(isset($_POST['register'])){

$username = $_POST['username'];
$password = $_POST['password'];
$first_name = $_POST['first_name'];
$last_name = $_POST['last_name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$address = $_POST['address'];

$query = "INSERT INTO customer
(username,password,first_name,last_name,email,phone_number,address)
VALUES
('$username','$password','$first_name','$last_name','$email','$phone','$address')";

$result = mysqli_query($conn,$query);

if($result){
$success = "Account created successfully!";
}else{
$error = "Error: ".mysqli_error($conn);
}

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register - MedCare</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light d-flex align-items-center" style="min-height:100vh;">

<div class="container">
<div class="row justify-content-center">

<div class="col-md-6 col-lg-5">
<div class="card shadow-sm p-4">

<div class="text-center mb-4">
<h4 class="fw-bold text-success">Create Account</h4>
<p class="text-muted small">Join MedCare for easy medicine ordering</p>
</div>

<?php if(isset($success)){ ?>
<div class="alert alert-success"><?php echo $success; ?></div>
<?php } ?>

<?php if(isset($error)){ ?>
<div class="alert alert-danger"><?php echo $error; ?></div>
<?php } ?>

<form method="POST">

<div class="mb-3">
<label class="form-label">Username</label>
<input type="text" name="username" class="form-control" required>
</div>

<div class="row">
<div class="col-md-6 mb-3">
<label class="form-label">First Name</label>
<input type="text" name="first_name" class="form-control" required>
</div>

<div class="col-md-6 mb-3">
<label class="form-label">Last Name</label>
<input type="text" name="last_name" class="form-control" required>
</div>
</div>

<div class="mb-3">
<label class="form-label">Email Address</label>
<input type="email" name="email" class="form-control" required>
</div>

<div class="mb-3">
<label class="form-label">Mobile Number</label>
<input type="text" name="phone" class="form-control" required>
</div>

<div class="mb-3">
<label class="form-label">Address</label>
<textarea name="address" class="form-control" rows="2" required></textarea>
</div>

<div class="mb-3">
<label class="form-label">Password</label>
<input type="password" name="password" class="form-control" required>
</div>

<div class="d-grid">
<button type="submit" name="register" class="btn btn-success">
Register
</button>
</div>

</form>

<div class="text-center mt-3">
<small>
Already have an account?
<a href="login.php" class="text-success text-decoration-none">
Login
</a>
</small>
</div>

</div>
</div>

</div>
</div>

</body>
</html>