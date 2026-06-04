<?php
include("../../includes/admin_auth.php");
include("../../includes/db_connect.php");
include("../../includes/header.php");

$message = "";

/* =========================
   FETCH CATEGORIES
========================= */
$cat_query = "SELECT * FROM categories";
$cat_result = mysqli_query($conn, $cat_query);


/* =========================
   HANDLE FORM SUBMISSION
========================= */
if(isset($_POST['add_medicine'])) {

    // Collect form data
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $ingredients = mysqli_real_escape_string($conn, $_POST['ingredients']);
    $price = $_POST['price'];
    $how_to_use = mysqli_real_escape_string($conn, $_POST['how_to_use']);
    $benefits = mysqli_real_escape_string($conn, $_POST['benefits']);
    $side_effects = mysqli_real_escape_string($conn, $_POST['side_effects']);
    $safety_precaution = mysqli_real_escape_string($conn, $_POST['safety_precaution']);
    $manufacturer = mysqli_real_escape_string($conn, $_POST['manufacturer']);
    $expiry_date = $_POST['expiry_date'];
    $stock = $_POST['stock'];
    $category_id = $_POST['category_id'];

    // Validate category
    if(empty($category_id)) {
        $message = "<div class='alert alert-danger'>Please Select Category</div>";
    } else {

        /* =========================
           IMAGE UPLOAD
        ========================= */
        $image_name = $_FILES['image']['name'];
        $temp_name = $_FILES['image']['tmp_name'];

        $target_dir = "../../assets/images/";
        $target_file = $target_dir . basename($image_name);

        if(move_uploaded_file($temp_name, $target_file)) {

            $query = "INSERT INTO medicines 
            (name, description, ingredients, price, image_url, how_to_use, benefits, side_effects, safety_precaution, manufacturer, expiry_date, stock, category_id)
            VALUES 
            ('$name','$description','$ingredients','$price','$image_name','$how_to_use','$benefits','$side_effects','$safety_precaution','$manufacturer','$expiry_date','$stock','$category_id')";

            if(mysqli_query($conn, $query)){
                $message = "<div class='alert alert-success'>Medicine Added Successfully!</div>";
            } else {
                $message = "<div class='alert alert-danger'>Database Error: " . mysqli_error($conn) . "</div>";
            }

        } else {
            $message = "<div class='alert alert-danger'>Image Upload Failed!</div>";
        }
    }
}
?>

<div class="container-fluid">
    <div class="row">

        <?php include("../../includes/sidebar.php"); ?>

        <div class="col-md-10 content">
            <h3 class="mb-4">Add Medicine</h3>

            <?php echo $message; ?>

            <div class="card p-4 shadow-sm">

                <form method="POST" enctype="multipart/form-data">

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Medicine Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Price (₹)</label>
                            <input type="number" step="0.01" name="price" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Stock</label>
                            <input type="number" name="stock" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Expiry Date</label>
                            <input type="date" name="expiry_date" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Manufacturer</label>
                            <input type="text" name="manufacturer" class="form-control">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Category</label>
                            <select name="category_id" class="form-select" required>
                                <option value="">Select Category</option>
                                <?php while($cat = mysqli_fetch_assoc($cat_result)) { ?>
                                    <option value="<?php echo $cat['category_id']; ?>">
                                        <?php echo $cat['category_name']; ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control"></textarea>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label class="form-label">Ingredients</label>
                            <textarea name="ingredients" class="form-control"></textarea>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label class="form-label">How To Use</label>
                            <textarea name="how_to_use" class="form-control"></textarea>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label class="form-label">Benefits</label>
                            <textarea name="benefits" class="form-control"></textarea>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label class="form-label">Side Effects</label>
                            <textarea name="side_effects" class="form-control"></textarea>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label class="form-label">Safety Precautions</label>
                            <textarea name="safety_precaution" class="form-control"></textarea>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Upload Image</label>
                            <input type="file" name="image" class="form-control" required>
                        </div>

                    </div>

                    <button type="submit" name="add_medicine" class="btn btn-primary">
                        Add Medicine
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