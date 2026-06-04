<?php
include("../../includes/admin_auth.php");
include("../../includes/db_connect.php");
include("../../includes/header.php");

?>

<div class="container-fluid">
    <div class="row">

        <?php include("../../includes/sidebar.php"); ?>

        <div class="col-md-10 content">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3>Manage Medicines</h3>
                <a href="add_medicine.php" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Add Medicine
                </a>
            </div>

            <?php
            $query = "SELECT * FROM medicines ORDER BY id DESC";
            $result = mysqli_query($conn, $query);
            ?>

            <div class="card p-3">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Image</th>
                                <th>Name</th>
                                <th>Price</th>
                                <th>Stock</th>
                                <th>Expiry</th>
                                <th>Manufacturer</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>

                        <?php while($row = mysqli_fetch_assoc($result)) { ?>

                            <tr>
                                <td><?php echo $row['id']; ?></td>

                                <td>
                                    <?php if($row['image_url']) { ?>
                                        <img src="../../assets/images/<?php echo $row['image_url']; ?>" width="50">
                                    <?php } ?>
                                </td>

                                <td><?php echo $row['name']; ?></td>
                                <td>₹ <?php echo $row['price']; ?></td>
                                <td>
                                    <?php 
                                    if($row['stock'] < 10) {
                                        echo "<span class='badge bg-danger'>".$row['stock']."</span>";
                                    } else {
                                        echo "<span class='badge bg-success'>".$row['stock']."</span>";
                                    }
                                    ?>
                                </td>
                                <td><?php echo $row['expiry_date']; ?></td>
                                <td><?php echo $row['manufacturer']; ?></td>

                                <td>
                                    <a href="edit_medicine.php?id=<?php echo $row['id']; ?>" 
                                       class="btn btn-sm btn-warning">
                                       Edit
                                    </a>

                                    <a href="delete_medicine.php?id=<?php echo $row['id']; ?>" 
   class="btn btn-sm btn-danger"
   onclick="return confirm('Are you sure you want to delete this medicine?');">
   Delete
</a>
                                </td>
                            </tr>

                        <?php } ?>

                        </tbody>
                    </table>
                </div>
            </div>

        </div>

    </div>
</div>

<?php include("../../includes/footer.php"); ?>