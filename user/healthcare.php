<?php
include('../config/db.php');

// Handle search
$search = "";
if (isset($_GET['search'])) {
    $search = $conn->real_escape_string($_GET['search']);
}

// Fetch healthcare products from DB
$sql = "SELECT * FROM healthcare_products WHERE name LIKE '%$search%' ";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Healthcare Products - MedCare</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">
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
    <a href="product.php" class="nav-link">Products</a>
    <a href="medicine.php" class="nav-link">Medicines</a>
    <a href="healthcare.php" class="nav-link active">Healthcare</a>
    <a href="ayurveda.php" class="nav-link">Ayurveda</a>
    <a href="health-insights.php" class="nav-link">Health Insights</a>
  </div>
</nav>

<!-- MAIN -->
<section class="py-5">
  <div class="container">

    <!-- TOP BAR -->
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h4 class="fw-bold">Healthcare Products</h4>
      <form method="GET" class="w-50 d-flex">
        <input type="text" name="search" class="form-control" placeholder="Search healthcare products..." value="<?php echo htmlspecialchars($search); ?>">
        <button class="btn btn-success ms-2">Search</button>
      </form>
    </div>

    <!-- PRODUCT GRID -->
    <div class="row g-4">
      <?php
      if ($result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
              ?>
              <div class="col-lg-3 col-md-6">
                <div class="product-card shadow-sm rounded p-3 text-center">
  <a href="healthcareproducts-details.php?id=<?php echo $row['id']; ?>" class="text-decoration-none text-dark">
    <img src="<?php echo $row['image_url']; ?>" class="img-fluid mb-3" alt="<?php echo $row['name']; ?>">
    <h6><?php echo $row['name']; ?></h6>
  </a>
  <p class="text-success fw-bold">₹<?php echo $row['price']; ?></p>
  <a href="add_to_cart_care.php?id=<?php echo $row['id']; ?>" class="btn btn-success btn-sm w-100">
Add to Cart
</a>
</div>

              </div>
              <?php
          }
      } else {
          echo '<p class="text-center">No products found.</p>';
      }
      ?>
    </div>

  </div>
</section>

<!-- FOOTER -->
<footer class="simple-footer">
  <div class="container text-center">
    <p class="mb-1 fw-semibold text-success">MedCare</p>
    <p class="mb-1 small text-muted">
      Providing trusted medicines & healthcare products.
    </p>
    <p class="small text-muted mb-0">
      © 2026 MedCare | All Rights Reserved
    </p>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php $conn->close(); ?>