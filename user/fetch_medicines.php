<?php
include('../config/db.php');

$medicines = [];
if(isset($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $query = mysqli_query($conn, "SELECT * FROM medicines WHERE name LIKE '%$search%'");
} elseif(isset($_GET['category'])) {
    $category = intval($_GET['category']);
    $query = mysqli_query($conn, "SELECT * FROM medicines WHERE category_id='$category'");
} else {
    $query = mysqli_query($conn, "SELECT * FROM medicines");
}

while($row = mysqli_fetch_assoc($query)) {
    $medicines[] = [
        'id' => $row['id'],
        'name' => $row['name'],
        'price' => $row['price'],
        'image' => $row['image'] // make sure this is proper URL or base64
    ];
}

echo json_encode($medicines);