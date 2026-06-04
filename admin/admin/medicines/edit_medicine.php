<?php
include("../../includes/admin_auth.php");
include("../../includes/db_connect.php");
include("../../includes/header.php");

if(!isset($_GET['id'])) {
    header("Location: manage_medicine.php");
    exit();
}

$id = $_GET['id'];

/* ======================
   FETCH EXISTING DATA
====================== */
$query = "SELECT * FROM medicines WHERE id = '$id'";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);

if(!$row) {
    header("Location: manage_medicine.php");
    exit();
}

/* ======================
   FETCH CATEGORIES
====================== */
$cat_query = "SELECT * FROM categories";
$cat_result = mysqli_query($conn, $cat_query);


/* ======================
   UPDATE MEDICINE
====================== */
$message = "";

if(isset($_POST['update_medicine'])) {

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $expiry_date = $_POST['expiry_date'];
    $manufacturer = mysqli_real_escape_string($conn, $_POST['manufacturer']);
    $category_id = $_POST['category_id'];

    $image_name = $row['image_url']; // old image by default

    // If new image uploaded
    if(!empty($_FILES['image']['name'])) {

        $new_image = $_FILES['image']['name'];
        $temp_name = $_FILES['image']['tmp_name'];
        $target_dir = "../../assets/images/";
        $target_file = $target_dir . basename($new_image);

        if(move_uploaded_file($temp_name, $target_file)) {

            // Delete old image
            if(!empty($image_name) && file_exists($target_dir.$image_name)) {
                unlink($target_dir.$image_name);
            }

            $image_name = $new_image;
        }
    }

    $update_query = "UPDATE medicines SET
        name='$name',
        price='$price',
        stock='$stock',
        expiry_date='$expiry_date',
        manufacturer='$manufacturer',
        category_id='$category_id',
        image_url='$image_name'
        WHERE id='$id'";

    if(mysqli_query($conn, $update_query)) {
        $message = "<div class='alert alert-success'>Medicine Updated Successfully!</div>";
    } else {
        $message = "<div class='alert alert-danger'>Update Failed: ".mysqli_error($conn)."</div>";
    }
}
?>

<div class="container-fluid">
<div class="row">

<?php include("../../includes/sidebar.php"); ?>

<div class="col-md-10 content">

<h3 class="mb-4">Edit Medicine</h3>

<?php echo $message; ?>

<div class="card p-4 shadow-sm">

<form method="POST" enctype="multipart/form-data">

<div class="row">

<div class="col-md-6 mb-3">
<label class="form-label">Medicine Name</label>
<input type="text" name="name" class="form-control"
value="<?php echo $row['name']; ?>" required>
</div>

<div class="col-md-6 mb-3">
<label class="form-label">Price</label>
<input type="number" step="0.01" name="price"
class="form-control"
value="<?php echo $row['price']; ?>" required>
</div>

<div class="col-md-6 mb-3">
<label class="form-label">Stock</label>
<input type="number" name="stock"
class="form-control"
value="<?php echo $row['stock']; ?>" required>
</div>

<div class="col-md-6 mb-3">
<label class="form-label">Expiry Date</label>
<input type="date" name="expiry_date"
class="form-control"
value="<?php echo $row['expiry_date']; ?>" required>
</div>

<div class="col-md-6 mb-3">
<label class="form-label">Manufacturer</label>
<input type="text" name="manufacturer"
class="form-control"
value="<?php echo $row['manufacturer']; ?>">
</div>

<div class="col-md-6 mb-3">
<label class="form-label">Category</label>
<select name="category_id" class="form-select" required>

<?php while($cat = mysqli_fetch_assoc($cat_result)) { ?>
<option value="<?php echo $cat['category_id']; ?>"
<?php if($cat['category_id'] == $row['category_id']) echo "selected"; ?>>
<?php echo $cat['category_name']; ?>
</option>
<?php } ?>

</select>
</div>

<div class="col-md-6 mb-3">
<label class="form-label">Current Image</label><br>
<?php if(!empty($row['image_url'])) { ?>
<img src="../../assets/images/<?php echo $row['image_url']; ?>" width="80">
<?php } ?>
</div>

<div class="col-md-6 mb-3">
<label class="form-label">Change Image (Optional)</label>
<input type="file" name="image" class="form-control">
</div>

</div>

<button type="submit" name="update_medicine"
class="btn btn-primary">
Update Medicine
</button>

<a href="manage_medicine.php" class="btn btn-secondary">
Back
</a>

</form>

</div>
</div>
</div>
</div>

<?php include("../../includes/footer.php"); ?>