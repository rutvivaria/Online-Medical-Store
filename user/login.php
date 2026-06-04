<?php
session_start();
include('../config/db.php');

if(isset($_POST['login'])){

$username = $_POST['username'];
$password = $_POST['password'];

$query = "SELECT * FROM customer
WHERE username='$username' AND password='$password'";

$result = mysqli_query($conn,$query);

if(mysqli_num_rows($result) == 1){

$user = mysqli_fetch_assoc($result);

$_SESSION['Customer_id'] = $user['Customer_id'];
$_SESSION['username'] = $user['username'];

header("Location: index.php");
exit();

}else{
$error = "Invalid username or password";
}

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - Medical Store</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg bg-white shadow-sm">
<div class="container">
<a class="navbar-brand fw-bold text-success" href="index.php">MedCare</a>

<div class="ms-auto">
<a href="index.php" class="btn btn-outline-success btn-sm">Home</a>
</div>
</div>
</nav>

<!-- LOGIN SECTION -->
<div class="container d-flex justify-content-center align-items-center" style="min-height: 80vh;">
<div class="card shadow p-4" style="width: 400px;">
<h4 class="text-center mb-4 fw-semibold">Login to Your Account</h4>

<?php if(isset($error)){ ?>
<div class="alert alert-danger"><?php echo $error; ?></div>
<?php } ?>

<form method="POST">

<div class="mb-3">
<label class="form-label">Username</label>
<input type="text" name="username" class="form-control" placeholder="Enter your username" required>
</div>

<div class="mb-3">
<label class="form-label">Password</label>
<input type="password" name="password" class="form-control" placeholder="Enter your password" required>
</div>

<button type="submit" name="login" class="btn btn-success w-100">Login</button>

<p class="text-center mt-3 mb-0">
Don’t have an account? 
<a href="register.php" class="text-success">Register</a>
</p>

</form>
</div>
</div>

<!-- FOOTER -->
<footer class="bg-white text-center py-3 shadow-sm">
<small class="text-muted">© 2026 MedCare. All rights reserved.</small>
</footer>

</body>
</html>