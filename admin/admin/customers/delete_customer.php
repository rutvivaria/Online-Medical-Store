<?php
include("../../includes/admin_auth.php");
include("../../includes/db_connect.php");

if(isset($_GET['id'])){
    $id = $_GET['id'];
    mysqli_query($conn, "DELETE FROM customer WHERE Customer_id='$id'");
}

header("Location: manage_customers.php");
exit();