<?php
include('../config/db.php');

$search = isset($_GET['search']) ? $_GET['search'] : '';
$category = isset($_GET['category']) ? $_GET['category'] : '';

$query = "SELECT * FROM medicines WHERE 1";

if($search != ''){
    $query .= " AND name LIKE '%$search%'";
}

if($category != ''){
    $query .= " AND category_id = '$category'";
}

$result = mysqli_query($conn, $query);

while($row = mysqli_fetch_assoc($result)){
?>
    <div class="col-md-4 mb-3">
        <div class="card shadow-sm">
            <div class="card-body text-center">
                <h5><?php echo $row['name']; ?></h5>
                <p>₹<?php echo $row['price']; ?></p>
                <a href="add_to_cart.php?id=<?php echo $row['id']; ?>" class="btn btn-success btn-sm">
                    Add to Cart
                </a>
            </div>
        </div>
    </div>
<?php
}
?>