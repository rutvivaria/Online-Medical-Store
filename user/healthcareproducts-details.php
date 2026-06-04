<?php
include('../config/db.php');

if(isset($_GET['id'])) {
    $id = intval($_GET['id']); // safer

    $query = mysqli_query($conn, "SELECT * FROM healthcare_products WHERE id = $id");

    if(mysqli_num_rows($query) > 0) {
        $product = mysqli_fetch_assoc($query);
    } else {
        echo "Product not found";
        exit();
    }
} else {
    echo "Invalid request";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo $product['name']; ?> - MedCare</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">

<style>
.product-detail-img {
    height: 350px;
    object-fit: contain;
}

.info-card {
    background: #ffffff;
    border: 1px solid #f0f0f0;
    transition: 0.3s ease;
}

.info-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
}
</style>

</head>
<body>

<!-- HEADER -->
<header class="shadow-sm bg-white py-3">
  <div class="container d-flex justify-content-between align-items-center">
    <h3 class="logo text-success fw-bold">MedCare</h3>
    <div>
      <a href="login.php" class="me-4 text-dark text-decoration-none">Login</a>
      <a href="account.php" class="me-4 text-dark text-decoration-none">Account</a>
      <a href="cart.php" class="text-dark text-decoration-none">Cart</a>
    </div>
  </div>
</header>

<!-- PRODUCT DETAILS -->
<section class="py-5">
  <div class="container">

    <!-- TOP SECTION -->
    <div class="row align-items-center">

      <!-- IMAGE -->
      <div class="col-md-5 text-center">
        <img src="<?php echo $product['image_url']; ?>" class="img-fluid product-detail-img" alt="<?php echo $product['name']; ?>">
      </div>

      <!-- INFO -->
      <div class="col-md-7">
        <h2 class="fw-bold mb-3"><?php echo $product['name']; ?></h2>

        <h4 class="text-success fw-bold mb-3">₹<?php echo $product['price']; ?></h4>

        <p class="text-muted mb-4">
            <?php echo $product['description']; ?>
        </p>

        <!-- Quantity -->
        <div class="d-flex align-items-center gap-3 mb-4">
          <label><strong>Quantity:</strong></label>
          <input type="number" value="1" min="1" class="form-control w-25">
        </div>

        <div class="d-flex gap-3">
           <a href="add_to_cart_care.php?id=<?php echo $product['id']; ?>" class="btn btn-success px-4">
Add to Cart
</a>
          <a href="healthcare.php" class="btn btn-outline-secondary">Back</a>
        </div>
      </div>

    </div>

    <!-- EXTRA INFORMATION SECTION -->
    <div class="row mt-5">

      <div class="col-md-6 mb-4">
        <div class="info-card p-4 shadow-sm rounded">
          <h5 class="fw-bold text-success mb-3">Manufacturer</h5>
          <p><?php echo $product['manufacturer']; ?></p>
        </div>
      </div>

      <div class="col-md-6 mb-4">
        <div class="info-card p-4 shadow-sm rounded">
          <h5 class="fw-bold text-success mb-3">Expiry Date</h5>
          <p><?php echo $product['expiry_date']; ?></p>
        </div>
      </div>

    </div>

  </div>
</section>

<!-- FOOTER -->
<footer class="mt-5 py-4 bg-light text-center">
  <p class="mb-1 fw-semibold text-success">MedCare</p>
  <p class="small text-muted">Providing trusted medicines & healthcare products.</p>
  <p class="small text-muted mb-0">© 2026 MedCare | All Rights Reserved</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>