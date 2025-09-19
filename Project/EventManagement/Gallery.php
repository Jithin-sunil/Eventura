<?php
include("../Assets/Connection/Connection.php");
include("Header.php");

$package_id = isset($_GET['pid']) ? $_GET['pid'] : "";

// Insert photo
if (isset($_POST['btn_submit']) && isset($_FILES['file_photo'])) {
    $photo = $_FILES['file_photo']['name'];
    $path = $_FILES['file_photo']['tmp_name'];
    if ($photo != "" && $path != "") {
        move_uploaded_file($path, "../Assets/Files/EventManagement/Photo/".$photo);
        $insQry = "INSERT INTO tbl_gallery (gallery_file, package_id) VALUES ('$photo', '$package_id')";
        if ($Con->query($insQry)) {
            ?>
            <script>
                alert("Photo Uploaded Successfully");
                window.location="Gallery.php?pid=<?php echo $package_id; ?>";
            </script>
            <?php
            exit();
        }
    }
}

// Delete photo
if (isset($_GET['did'])) {
    $galleryId = $_GET['did'];
    $delQry = "DELETE FROM tbl_gallery WHERE gallery_id='$galleryId'";
    if ($Con->query($delQry)) {
        ?>
        <script>
            alert("Photo Deleted Successfully");
            window.location="Gallery.php?pid=<?php echo $package_id; ?>";
        </script>
        <?php
        exit();
    }
}
?>

<div class="container my-5">
    <h2 class="text-center mb-4">Package Gallery</h2>

    <div class="card shadow-sm mb-5">
        <div class="card-body">
            <form action="" method="post" enctype="multipart/form-data">
                <div class="row g-3">
                    <div class="col-12">
                        <label for="file_photo" class="form-label">Photo</label>
                        <input type="file" name="file_photo" id="file_photo" class="form-control" required>
                    </div>
                    <div class="col-12 text-center">
                        <input type="submit" name="btn_submit" value="Upload" class="btn btn-primary">
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Sl No</th>
                            <th>Photo</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $i = 0;
                        $selQry = "SELECT * FROM tbl_gallery WHERE package_id='$package_id'";
                        $row = $Con->query($selQry);
                        if ($row->num_rows > 0) {
                            while ($data = $row->fetch_assoc()) {
                                $i++;
                                ?>
                                <tr>
                                    <td><?php echo $i; ?></td>
                                    <td>
                                        <img src="../Assets/Files/EventManagement/Photo/<?php echo $data['gallery_file']; ?>" class="img-fluid" style="max-width: 170px; max-height: 200px;" alt="Gallery Photo">
                                    </td>
                                    <td>
                                        <a href="Gallery.php?did=<?php echo $data['gallery_id']; ?>&pid=<?php echo $package_id; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this photo?');">Delete</a>
                                    </td>
                                </tr>
                                <?php
                            }
                        } else {
                            ?>
                            <tr>
                                <td colspan="3" class="text-center">No Photos Found</td>
                            </tr>
                            <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php
include("Footer.php");
?>