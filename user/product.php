<?php
include('../config/db.php');

// Fetch Medicines
$medicine_query = mysqli_query($conn, "SELECT * FROM products WHERE category='medicine'");

// Fetch Healthcare
$healthcare_query = mysqli_query($conn, "SELECT * FROM products WHERE category='healthcare'");

// Fetch Ayurveda
$ayurveda_query = mysqli_query($conn, "SELECT * FROM products WHERE category='ayurveda'");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Products - MedCare</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">

<style>
/* Hover effect for product cards */
.product-card {
    transition: transform 0.3s, box-shadow 0.3s;
    position: relative;
}
.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
}
.product-card img {
    transition: transform 0.3s;
}
.product-card:hover img {
    transform: scale(1.05);
}
/* Hover buttons */
.product-card .hover-btns {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    opacity: 0;
    transition: opacity 0.3s;
}
.product-card:hover .hover-btns {
    opacity: 1;
}
.product-card .hover-btns a {
    margin: 3px;
}

/* Sidebar interactive links */
.sidebar .quick-link {
    display: block;
    padding: 12px 15px;
    margin-bottom: 10px;
    border-radius: 8px;
    background: #f8f9fa;
    color: #333;
    text-decoration: none;
    font-weight: 500;
    transition: background 0.3s, transform 0.3s;
}
.sidebar .quick-link:hover {
    background: #e6f7ed;
    transform: translateX(5px);
    color: #198754;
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

<!-- NAV -->
<nav class="bg-light border-top border-bottom">
  <div class="container py-2 d-flex justify-content-center gap-5">
    <a href="index.php" class="nav-link">Home</a>
    <a href="product.php" class="nav-link active">Products</a>
    <a href="healthcare.php" class="nav-link">Healthcare</a>
    <a href="ayurveda.php" class="nav-link">Ayurveda</a>
    <a href="health-insights.php" class="nav-link">Health Insights</a>
  </div>
</nav>

<!-- MAIN -->
<section class="py-5">
  <div class="container">
    <div class="row">

      <!-- SIDEBAR -->
      <div class="col-lg-3">
        <div class="sidebar p-4 shadow-sm rounded">

          <h5 class="mb-3">Quick Links</h5>
          <a href="medicine.php" class="quick-link">Browse Medicines</a>
          <a href="healthcare.php" class="quick-link">Healthcare Essentials</a>
          <a href="ayurveda.php" class="quick-link">Ayurveda Products</a>
          <a href="cart.php" class="quick-link">Your Cart</a>
          <a href="health-insights.php" class="quick-link">Health Insights & Tips</a>
          
        </div>
      </div>

      <!-- RIGHT CONTENT -->
      <div class="col-lg-9">

        <!-- SEARCH BAR 
        <div class="search-box shadow-sm p-3 rounded mb-4 bg-white">
          <input type="text" class="form-control" placeholder="Search medicines, healthcare products...">
        </div>-->

        <h4 class="fw-bold mb-4">Explore Products</h4>

        <!-- MEDICINES SECTION -->
<h5 class="fw-semibold mb-3">
  <a href="medicine.php" class="section-link">Browse our Medicines >></a>
</h5>
<div class="row g-4 mb-5">
  <?php while($row = mysqli_fetch_assoc($medicine_query)) { ?>
  <div class="col-lg-3 col-md-6">
    <div class="product-card shadow-sm rounded p-3 text-center">
      <img src="<?php echo $row['image_url']; ?>" class="img-fluid mb-3">
      <h6><?php echo $row['name']; ?></h6>
      <!-- Removed Buy Now button -->
    </div>
  </div>
  <?php } ?>
</div>

<!-- HEALTHCARE SECTION -->
<h5 class="fw-semibold mb-3">
  <a href="healthcare.php" class="section-link">Browse Healthcare essentials >></a>
</h5>
<div class="row g-4 mb-5">
  <?php while($row = mysqli_fetch_assoc($healthcare_query)) { ?>
  <div class="col-lg-3 col-md-6">
    <div class="product-card shadow-sm rounded p-3 text-center">
      <img src="<?php echo $row['image_url']; ?>" class="img-fluid mb-3">
      <h6><?php echo $row['name']; ?></h6>
      <!-- Removed Buy Now button -->
    </div>
  </div>
  <?php } ?>
</div>

<!-- AYURVEDA SECTION -->
<h5 class="fw-semibold mb-3">
  <a href="ayurveda.php" class="section-link">Explore Ayurveda >></a>
</h5>
<div class="row g-4 mb-5">
  <?php while($row = mysqli_fetch_assoc($ayurveda_query)) { ?>
  <div class="col-lg-3 col-md-6">
    <div class="product-card shadow-sm rounded p-3 text-center">
      <img src="<?php echo $row['image_url']; ?>" class="img-fluid mb-3">
      <h6><?php echo $row['name']; ?></h6>
      <!-- Removed Buy Now button -->
    </div>
  </div>
  <?php } ?>
</div>
        <!-- INFO SECTION -->
        <div class="row g-4 mb-5">
          <div class="col-md-4">
            <div class="info-card shadow-sm rounded p-4 text-center">
              <img src="images/med-info1.jpg" class="img-fluid mb-3">
              <h6>Quality Medicines</h6>
              <p>All medicines are verified and approved by licensed suppliers.</p>
            </div>
          </div>
          <div class="col-md-4">
            <div class="info-card shadow-sm rounded p-4 text-center">
              <img src="images/med-info2.jpg" class="img-fluid mb-3">
              <h6>Fast Delivery</h6>
              <p>Get your healthcare products delivered safely and quickly.</p>
            </div>
          </div>
          <div class="col-md-4">
            <div class="info-card shadow-sm rounded p-4 text-center">
              <img src="images/med-info3.jpg" class="img-fluid mb-3">
              <h6>Trusted Service</h6>
              <p>Trusted by thousands of customers and healthcare providers.</p>
            </div>
          </div>
        </div>

        <!-- CONTACT SECTION -->
        <div class="contact-box shadow-sm rounded p-4 bg-light">
          <h5 class="mb-3">Need Assistance?</h5>
          <p>Contact our medical support team for help and guidance.</p>
          <p><strong>Doctor:</strong> Dr. XYZ</p>
          <p><strong>Hospital:</strong> ABC Healthcare Center</p>
          <p><strong>Phone:</strong> +91 9876543210</p>
        </div>

      </div>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer class="simple-footer">
  <div class="container text-center">
    <p class="mb-1 fw-semibold text-success">MedCare</p>
    <p class="mb-1 small text-muted">Providing trusted medicines & healthcare products.</p>
    <p class="small text-muted mb-0">© 2026 MedCare | All Rights Reserved</p>
  </div>
</footer>
</body>
</html>