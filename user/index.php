

<?php
session_start();
include('../config/db.php');


$category_query = mysqli_query($conn, "SELECT * FROM categories");

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Medplus - Online Medical Store</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="css/style.css">
</head>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<body>

<!-- HEADER -->
<nav class="navbar navbar-light bg-white shadow-sm py-3">
  <div class="container">
    <a class="navbar-brand fw-bold text-success fs-4" href="#">MedPlus</a>

    <div>
      
      

<?php if(isset($_SESSION['Customer_id'])) { ?>

  <span class="me-3">Welcome <?php echo $_SESSION['username']; ?></span>
  <a href="account.php" class="me-3 text-dark text-decoration-none">Account</a>
  <a href="logout.php" class="me-3 text-dark text-decoration-none">Logout</a>

<?php } else { ?>

  <a href="login.php" class="me-3 text-dark text-decoration-none">Login</a>

<?php } ?>

<a href="cart.php" class="text-dark text-decoration-none">Cart</a>


    </div>
  </div>
</nav>

<!-- SLIDER -->
<section>
  <div id="healthCarousel" class="carousel slide" data-bs-ride="carousel">

    <div class="carousel-inner">

      <div class="carousel-item active">
        <div class="carousel-overlay d-flex align-items-center justify-content-center text-center">
          <div>
            <h2 class="fw-bold">💧 Stay Hydrated</h2>
            <p>Drinking enough water improves immunity and skin health.</p>
          </div>
        </div>
        <img src="https://images.unsplash.com/photo-1582719478250-c89cae4dc85b" class="d-block w-100 carousel-img">
      </div>

      <div class="carousel-item">
        <div class="carousel-overlay d-flex align-items-center justify-content-center text-center">
          <div>
            <h2 class="fw-bold">🥦 Eat Balanced Diet</h2>
            <p>Include fruits and vegetables daily.</p>
          </div>
        </div>
        <img src="https://images.unsplash.com/photo-1490645935967-10de6ba17061" class="d-block w-100 carousel-img">
      </div>

    </div>

    <button class="carousel-control-prev" type="button" data-bs-target="#healthCarousel" data-bs-slide="prev">
      <span class="carousel-control-prev-icon"></span>
    </button>

    <button class="carousel-control-next" type="button" data-bs-target="#healthCarousel" data-bs-slide="next">
      <span class="carousel-control-next-icon"></span>
    </button>

  </div>
</section>

<!-- MAIN LINK MENU -->
<section class="py-3 bg-light border-bottom">
  <div class="container text-center">
    <a href="product.php" class="main-link mx-4">Products</a>
    <!--<a href="ayurveda.php" class="main-link mx-4">Ayurveda</a>
    <a href="healthcare.php" class="main-link mx-4">Healthcare</a>-->
    
    <a href="health-insights.php" class="main-link mx-4">Health Insights</a>
    <a href="about.php" class="main-link mx-4">Our story</a>
  </div>
</section>

<!-- SEARCH SECTION -->
<section class="py-5">
  <div class="container">
    <div class="search-box shadow d-flex">
      <input type="text" id="search-input" class="form-control form-control-lg" placeholder="Search medicines...">
      <button id="search-btn" class="btn btn-success px-4">Search</button>
    </div>

    <!-- Container to show search/category results -->
    <div id="search-results" class="mt-4"></div>
  </div>
</section>

<!-- CATEGORY SECTION -->
<section class="pb-5">
  <div class="container">
    <h3 class="text-center fw-bold mb-4">Shop by Health Needs</h3>

    <!--<div class="row g-4">

      <div class="col-md-3">
        <div class="category-card shadow-sm">Cold & Cough</div>
      </div>

      <div class="col-md-3">
        <div class="category-card shadow-sm">Fever</div>
      </div>

      <div class="col-md-3">
        <div class="category-card shadow-sm">Diabetes</div>
      </div>

      <div class="col-md-3">
        <div class="category-card shadow-sm">Heart Care</div>
      </div>

      <div class="col-md-3">
        <div class="category-card shadow-sm">Vitamins</div>
      </div>

      <div class="col-md-3">
        <div class="category-card shadow-sm">Pain Relief</div>
      </div>

      <div class="col-md-3">
        <div class="category-card shadow-sm">Skin Care</div>
      </div>

      <div class="col-md-3">
        <div class="category-card shadow-sm">Baby Care</div>
      </div>

    </div>-->
    <div class="row g-4">

<?php

if(!$category_query){
    die("Query Failed: " . mysqli_error($conn));
}

while($row = mysqli_fetch_assoc($category_query))
{
?>

<div class="col-md-3">
  <div class="category-card shadow-sm category-item" data-id="<?php echo $row['category_id']; ?>">
  <?php echo $row['category_name']; ?>
</div>
</div>

<?php
}
?>


</div>
  </div>
</section>

<!-- TRENDING PRODUCTS -->
<section class="bg-light py-5">
  <div class="container">
    <h3 class="fw-bold text-center mb-4">Trending Products</h3>
    <div class="row g-4">

      <div class="col-md-4">
        <div class="card shadow-sm product-card">
          <img src="data:image/jpeg;base64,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" class="card-img-top">
          <div class="card-body text-center">
            <h5>Paracetamol</h5>
            
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card shadow-sm product-card">
          <img src="data:image/jpeg;base64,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gwKT07TdpVPlYh+IYfzmLXx+F5uj7MnF7ydDpW3IjeaqfiJrpnMQwVRiqYbZ6eSAgIEazQoxyQ2fPe+R9xzxKps0TOZ+crIu1RGI+UNoqUc4H4/qZ72Yh4zLTfdwcA+7wH4eP49PfPFVXDg9U09VR2po2dCWILDkBRjy4558uswaqxVco482zT3qaK+HJUans2xDjax4zlVOOOvhOXd0l2icYz8HTt6u3XGc4RLNMxB4Ix5jHMqi1XHHC+m7Tnmv9E9etQU3jFlYyCDgkdNy+fvE7VqaNTRsXI4w5V2m5pK95an/ABn7xLx+zRpULZy3td2wyFQ45Y8nLHAA+4dImxFiiZ7eyenD5o94nUVxHZ2x148vgqtPomKlieHw3J64LDccc9f98TBbs11UZ6t1y/RTVER2LLs3T7Q67wScEKPvAJ6ZPh8ffPF/T17mqnOf/YZL92KqoqwsAGG7cp5XaccDPTd98z5vUbe8t5iYxw4Rnln4s3+M4xLGqlh0UnPUEcGZdLY1NNUbNGYnnmOEw9V1UTHNMpQAsB0BxPs7Vum3RFFMYiGGZmZzLdLEEBAQEBAQEDGzoYFV6WjOiY+XdH+8o/nMusjNqWz2fOL9Pn8ll2LZu09B86q//wAiXWvyU/BRfjF2qPGUzMsVGYDdAboHgaB7mBGtr9oEDljzx0x7/D7+vlK6qeOYe4ngytTgAeJGT7hz/LH4yaqeGERPag9p6n2thxjg/wC/zlF+qc4atPbjG0qNXduxMdycw2242UK6vODyCOVI4IPuMoqoy0RXGMLPTdtsg2Xr3i4xlQC33MCeZpo1VdEbN2NqOv1YrmkpqnatTien0bKxpn/4NqqzFSVsJxgHO3BI49wM924sT/rnE9J+TxVN+n/ZTmI6fNMTQA53WIFKWJ80Cp9vbk5LHnCiX000xOZmMffizXLm1GIiezn5+HihjsDT19LrVwFA224ICqqDG0Z+iiD3gffF3VWLf56oVRRVPKEnQaNa2Zqe9YuApNpyOPHpnPX4+4YyV665XExp6JnxnhD3u4j80plGctnrk5nStbWxG3zxx+KqcZ4N09oICAgICAgIHhECDdoATmBr9WCA9WCA9WCA9WCA9WCA9WCA9WCA9WCA9WCA9WQHq2MGT1bGDJ6tkYMnq33xiE5k9WxiDJ6t98YgyDs73mShPpr2jEDZAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQP/2Q==" class="card-img-top">
          <div class="card-body text-center">
            <h5>Vitamin C</h5>
      
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card shadow-sm product-card">
          <img src="data:image/jpeg;base64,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" class="card-img-top">
          <div class="card-body text-center">
            <h5>Ayurvedic Oil</h5>
            
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- HEALTH INSIGHTS 
<section class="py-5">
  <div class="container">
    <h3 class="fw-bold text-center mb-4">Health Insights</h3>
    <div class="row g-4">

      <div class="col-md-4">
        <div class="card shadow-sm p-3 text-center">
          <h5>Boost Immunity</h5>
          <p>Simple daily habits to improve immunity.</p>
          <button class="btn btn-outline-success btn-sm">Read More</button>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card shadow-sm p-3 text-center">
          <h5>Winter Care</h5>
          <p>Protect yourself during cold season.</p>
          <button class="btn btn-outline-success btn-sm">Read More</button>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card shadow-sm p-3 text-center">
          <h5>Joint Pain Tips</h5>
          <p>Best practices for joint health.</p>
          <button class="btn btn-outline-success btn-sm">Read More</button>
        </div>
      </div>

    </div>
  </div>
</section>-->
<!-- HEALTH INSIGHTS -->
<section class="py-5 bg-light">
  <div class="container">
    <h3 class="fw-bold text-center mb-5">Health Insights</h3>

    <div class="row g-4">

      <!-- Insight 1 -->
      <div class="col-md-4">
        <div class="card shadow-sm p-4 text-center h-100">
          <h5 class="fw-semibold">Boost Immunity</h5>
          <p class="text-muted small">
            Simple daily habits to improve immunity.
          </p>

          <button class="btn btn-outline-success btn-sm mt-auto"
                  data-bs-toggle="modal"
                  data-bs-target="#immunityModal">
            Read More
          </button>
        </div>
      </div>

      <!-- Insight 2 -->
      <div class="col-md-4">
        <div class="card shadow-sm p-4 text-center h-100">
          <h5 class="fw-semibold">Winter Care</h5>
          <p class="text-muted small">
            Protect yourself during cold season.
          </p>

          <button class="btn btn-outline-success btn-sm mt-auto"
                  data-bs-toggle="modal"
                  data-bs-target="#winterModal">
            Read More
          </button>
        </div>
      </div>

      <!-- Insight 3 -->
      <div class="col-md-4">
        <div class="card shadow-sm p-4 text-center h-100">
          <h5 class="fw-semibold">Joint Pain Tips</h5>
          <p class="text-muted small">
            Best practices for joint health.
          </p>

          <button class="btn btn-outline-success btn-sm mt-auto"
                  data-bs-toggle="modal"
                  data-bs-target="#jointModal">
            Read More
          </button>
        </div>
      </div>

    </div>
  </div>
</section>
<!-- Immunity Modal -->
<div class="modal fade" id="immunityModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Boost Immunity</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <ul>
          <li>Eat vitamin-rich fruits and vegetables.</li>
          <li>Exercise regularly.</li>
          <li>Sleep 7–8 hours daily.</li>
          <li>Stay hydrated.</li>
        </ul>
      </div>
    </div>
  </div>
</div>

<!-- Winter Care Modal -->
<div class="modal fade" id="winterModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Winter Care</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <ul>
          <li>Wear warm layered clothing.</li>
          <li>Moisturize your skin daily.</li>
          <li>Drink warm fluids.</li>
          <li>Avoid sudden temperature changes.</li>
        </ul>
      </div>
    </div>
  </div>
</div>

<!-- Joint Pain Modal -->
<div class="modal fade" id="jointModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Joint Pain Tips</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <ul>
          <li>Maintain healthy weight.</li>
          <li>Do light stretching exercises.</li>
          <li>Use warm compress if needed.</li>
          <li>Include calcium-rich foods in diet.</li>
        </ul>
      </div>
    </div>
  </div>
</div>

<!-- FOOTER 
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
</footer>-->
<footer class="bg-white border-top mt-5 pt-4 pb-3">
  <div class="container text-center">

    <!-- Our Story Highlight -->
    <div class="mb-4">
      <a href="about.php" class="text-decoration-none">
        <div class="p-3 border rounded shadow-sm d-inline-block hover-card">
          <h6 class="mb-1 text-success fw-semibold">Our Story</h6>
          <small class="text-muted">
            click to Learn more about who we are and what we stand for
          </small>
        </div>
      </a>
    </div>

    <small class="text-muted">
      © 2026 MedCare. All rights reserved.
    </small>

  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
$(document).ready(function(){

    // SEARCH BUTTON
    $('#search-btn').click(function(){  
    var search = $('#search-input').val();  
    
    $.ajax({  
        url: 'search.php',  
        method: 'GET',  
        data: { search: search },  
        success: function(data){  
            $('#search-results').html('<div class="row">'+data+'</div>');
            $('#category-results').html(''); // optional: clear category results
        }  
    });  
});

    // CATEGORY CLICK
    $('.category-item').click(function(){
        var category = $(this).data('id');

        $.ajax({
            url: 'search.php',
            method: 'GET',
            data: { category: category },
            success: function(data){
                $('#search-results').html('<div class="row">'+data+'</div>');
                
            }
        });
    });

});
</script>
</body>
</html> 