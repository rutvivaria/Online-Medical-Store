<?php
/*include('config.php');

//$query = mysqli_query($conn, "SELECT id, name, price, image_url FROM medicines");
if(isset($_GET['search']))
{
  $search = $_GET['search'];

  $query = mysqli_query($conn, 
  "SELECT id, name, price, image_url 
   FROM medicines 
   WHERE name LIKE '%$search%'");
}
else
{
  $query = mysqli_query($conn, 
  "SELECT id, name, price, image_url FROM medicines");
}*/
include('../config/db.php');

$query = "";

// 🔍 SEARCH + CATEGORY FILTER
if(isset($_GET['search']) && isset($_GET['category_id'])){

  $search = $_GET['search'];
  $category_id = $_GET['category_id'];

  $query = mysqli_query($conn, 
  "SELECT id, name, price, image_url 
   FROM medicines 
   WHERE name LIKE '%$search%' 
   AND category_id='$category_id'");
}

// 🔍 ONLY SEARCH
elseif(isset($_GET['search'])){

  $search = $_GET['search'];

  $query = mysqli_query($conn, 
  "SELECT id, name, price, image_url 
   FROM medicines 
   WHERE name LIKE '%$search%'");
}

// 📂 ONLY CATEGORY
elseif(isset($_GET['category_id'])){

  $category_id = $_GET['category_id'];

  $query = mysqli_query($conn, 
  "SELECT id, name, price, image_url 
   FROM medicines 
   WHERE category_id='$category_id'");
}

// 📦 DEFAULT (ALL)
else{

  $query = mysqli_query($conn, 
  "SELECT id, name, price, image_url FROM medicines");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Medicines - MedCare</title>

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
    <a href="medicine.php" class="nav-link active">Medicines</a>
    <a href="healthcare.php" class="nav-link">Health care</a>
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

          <h5 class="mb-3">Categories</h5>
          
            <!--<li><a href="#">stomach care </a></li>
            <li><a href="#">Pain relief</a></li>
            <li><a href="#">Diabetes</a></li>
            <li><a href="#">Skin Care</a></li>
            <li><a href="#">Vitamins & Supplements </a></li>
            <li><a href="#">Respiratory</a></li>
            <li><a href="#">Liver Care</a></li>
            <li><a href="#">Oral Care</a></li>
            <li><a href="#">Cold & Immunity</a></li>
            <li><a href="#">Elderly Care</a></li>-->
            <ul class="list-unstyled category-list">
  <li><a href="medicine.php?category_id=1">Stomach Care</a></li>
  <li><a href="medicine.php?category_id=2">Pain Relief</a></li>
  <li><a href="medicine.php?category_id=3">Diabetes</a></li>
  <li><a href="medicine.php?category_id=4">Skin Care</a></li>
  <li><a href="medicine.php?category_id=5">Vitamins & Supplements</a></li>
  <li><a href="medicine.php?category_id=6">Respiratory</a></li>
  <li><a href="medicine.php?category_id=7">Liver Care</a></li>
  <li><a href="medicine.php?category_id=8">Oral Care</a></li>
  <li><a href="medicine.php?category_id=9">Cold & Immunity</a></li>
  <li><a href="medicine.php?category_id=10">Elderly Care</a></li>
</ul>
             

          

        </div>
      </div>

      <!-- PRODUCT AREA -->
      <div class="col-lg-9">

        <!-- TOP BAR -->
        <div class="d-flex justify-content-between align-items-center mb-4">
          <h4 class="fw-bold">Medicines</h4>
          <!--<input type="text" class="form-control w-50" placeholder="Search medicines...">-->
          <form method="GET" action="" class="d-flex w-50">
<input type="text" name="search" class="form-control me-2" placeholder="Search medicines...">
<button class="btn btn-success">Search</button>
</form>
        </div>
<h4 class="fw-bold">
<?php
if(isset($_GET['category_id'])){
  echo "Filtered Medicines";
} 
?>
</h4>
        <!-- PRODUCT GRID -->
        <div class="row g-4">
<?php while($row = mysqli_fetch_assoc($query)) { ?>
<div class="col-lg-3 col-md-6 flex">
  <a href="product-details.php?id=<?php echo $row['id']; ?>&type=medicine" class="text-decoration-none text-dark w-100">
  <!--<a href="medicine-details.php?id=<?php echo $row['id']; ?>" style="text-decoration:none; color:inherit;">-->
    <!--<div class="product-card shadow-sm rounded p-3 text-center">-->
      <div class="product-card shadow-sm rounded p-3 text-center w-100">
      <img src="<?php echo $row['image_url']; ?>" class="img-fluid mb-3">
      <h6><?php echo $row['name']; ?></h6>
      <p class="text-success fw-bold">₹<?php echo $row['price']; ?></p>
      <!--<button class="btn btn-success btn-sm w-100">Add to Cart</button>-->
      <a href="add_to_cart.php?id=<?php echo $row['id']; ?>" class="btn btn-success btn-sm w-100">
Add to Cart
</a>
    </div>
  </a>
</div>
<?php } ?>
          <!-- 8 Sample Products 
          <div class="col-lg-3 col-md-6">
            <div class="product-card shadow-sm rounded p-3 text-center">
              <img src="images/products/med1.jpg" class="img-fluid mb-3">
              <h6>Paracetamol 500mg</h6>
              <p class="text-success fw-bold">₹50</p>
              <button class="btn btn-success btn-sm w-100">Add to Cart</button>
            </div>
          </div>

          <div class="col-lg-3 col-md-6">
            <div class="product-card shadow-sm rounded p-3 text-center">
              <img src="images/products/med2.jpg" class="img-fluid mb-3">
              <h6>Cough Syrup</h6>
              <p class="text-success fw-bold">₹120</p>
              <button class="btn btn-success btn-sm w-100">Add to Cart</button>
            </div>
          </div>

          <div class="col-lg-3 col-md-6">
            <div class="product-card shadow-sm rounded p-3 text-center">
              <img src="images/products/med3.jpg" class="img-fluid mb-3">
              <h6>Vitamin Tablets</h6>
              <p class="text-success fw-bold">₹90</p>
              <button class="btn btn-success btn-sm w-100">Add to Cart</button>
            </div>
          </div>

          <div class="col-lg-3 col-md-6">
            <div class="product-card shadow-sm rounded p-3 text-center">
              <img src="images/products/med4.jpg" class="img-fluid mb-3">
              <h6>Antibiotic</h6>
              <p class="text-success fw-bold">₹180</p>
              <button class="btn btn-success btn-sm w-100">Add to Cart</button>
            </div>
          </div>

         
          <div class="col-lg-3 col-md-6">
            <div class="product-card shadow-sm rounded p-3 text-center">
              <img src="images/products/med1.jpg" class="img-fluid mb-3">
              <h6>Pain Relief Gel</h6>
              <p class="text-success fw-bold">₹75</p>
              <button class="btn btn-success btn-sm w-100">Add to Cart</button>
            </div>
          </div>

          <div class="col-lg-3 col-md-6">
            <div class="product-card shadow-sm rounded p-3 text-center">
              <img src="images/products/med2.jpg" class="img-fluid mb-3">
              <h6>Allergy Tablet</h6>
              <p class="text-success fw-bold">₹110</p>
              <button class="btn btn-success btn-sm w-100">Add to Cart</button>
            </div>
          </div>

          <div class="col-lg-3 col-md-6">
            <div class="product-card shadow-sm rounded p-3 text-center">
              <img src="images/products/med3.jpg" class="img-fluid mb-3">
              <h6>Vitamin Tablets</h6>
              <p class="text-success fw-bold">₹90</p>
              <button class="btn btn-success btn-sm w-100">Add to Cart</button>
            </div>
          </div>

          <div class="col-lg-3 col-md-6">
            <div class="product-card shadow-sm rounded p-3 text-center">
              <img src="images/products/med3.jpg" class="img-fluid mb-3">
              <h6>Vitamin Tablets</h6>
              <p class="text-success fw-bold">₹90</p>
              <button class="btn btn-success btn-sm w-100">Add to Cart</button>
            </div>
          </div>

          <div class="col-lg-3 col-md-6">
            <div class="product-card shadow-sm rounded p-3 text-center">
              <img src="images/products/med3.jpg" class="img-fluid mb-3">
              <h6>Vitamin Tablets</h6>
              <p class="text-success fw-bold">₹90</p>
              <button class="btn btn-success btn-sm w-100">Add to Cart</button>
            </div>
          </div>

          <div class="col-lg-3 col-md-6">
            <div class="product-card shadow-sm rounded p-3 text-center">
              <img src="images/products/med3.jpg" class="img-fluid mb-3">
              <h6>Vitamin Tablets</h6>
              <p class="text-success fw-bold">₹90</p>
              <button class="btn btn-success btn-sm w-100">Add to Cart</button>
            </div>
          </div>

          <div class="col-lg-3 col-md-6">
            <div class="product-card shadow-sm rounded p-3 text-center">
              <img src="images/products/med3.jpg" class="img-fluid mb-3">
              <h6>Vitamin Tablets</h6>
              <p class="text-success fw-bold">₹90</p>
              <button class="btn btn-success btn-sm w-100">Add to Cart</button>
            </div>
          </div>

          <div class="col-lg-3 col-md-6">
            <div class="product-card shadow-sm rounded p-3 text-center">
              <img src="images/products/med3.jpg" class="img-fluid mb-3">
              <h6>Vitamin Tablets</h6>
              <p class="text-success fw-bold">₹90</p>
              <button class="btn btn-success btn-sm w-100">Add to Cart</button>
            </div>
          </div>-->


        </div>

      </div>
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