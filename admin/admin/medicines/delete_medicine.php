<?php
include("../../includes/admin_auth.php");
include("../../includes/db_connect.php");

if(isset($_GET['id'])) {

    $id = $_GET['id'];

    // Get image name first
    $get_query = "SELECT image_url FROM medicines WHERE id = '$id'";
    $result = mysqli_query($conn, $get_query);
    $row = mysqli_fetch_assoc($result);

    if($row) {

        $image_name = $row['image_url'];
        $image_path = "../../assets/images/" . $image_name;

        // Delete image file if exists
        if(!empty($image_name) && file_exists($image_path)) {
            unlink($image_path);
        }

        // Delete record
        $delete_query = "DELETE FROM medicines WHERE id = '$id'";
        mysqli_query($conn, $delete_query);
    }
}

header("Location: manage_medicine.php");
exit();
?>