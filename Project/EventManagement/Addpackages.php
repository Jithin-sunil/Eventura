<?php
include("../Assets/Connection/Connection.php");
include("Header.php");

if (isset($_POST['btn_submit'])) {
    $title = $_POST['txt_title'];
    $description = $_POST['txt_description'];
    $amount = $_POST['txt_amount'];
    $insQry = "INSERT INTO tbl_package(package_name, package_description, package_rate, eventmanagement_id) 
               VALUES ('$title','$description','$amount','".$_SESSION['eid']."')";
    if ($Con->query($insQry)) {
        ?>
        <script>
            alert("Data Inserted");
            window.location="Addpackages.php";
        </script>
        <?php
    } else {
        ?>
        <script>
            alert("Insertion Failed");
            window.location="Addpackages.php";
        </script>
        <?php
    }
}

if (isset($_GET['did'])) {
    $delQry = "DELETE FROM tbl_package WHERE package_id='".$_GET['did']."'";
    if ($Con->query($delQry)) {
        ?>
        <script>
            alert("Deleted");
            window.location="Addpackages.php";
        </script>
        <?php
    }
}
?>

<div class="container my-5">
    <h1 class="text-center mb-4">Add Packages</h1>

    <div class="card shadow-sm mb-5">
        <div class="card-body">
            <form method="post" action="">
                <div class="row g-3">
                    <div class="col-12">
                        <label for="txt_title" class="form-label">Title</label>
                        <input type="text" name="txt_title" id="txt_title" class="form-control" required>
                    </div>
                    <div class="col-12">
                        <label for="txt_description" class="form-label">Description</label>
                        <textarea name="txt_description" id="txt_description" class="form-control" required rows="5" cols="45"></textarea>
                    </div>
                    <div class="col-12">
                        <label for="txt_amount" class="form-label">Amount</label>
                        <input type="number" name="txt_amount" id="txt_amount" class="form-control" required step="0.01" min="0">
                    </div>
                    <div class="col-12 text-center">
                        <input type="submit" name="btn_submit" value="Submit" class="btn btn-primary">
                    </div>
                </div>
            </form>
        </div>
    </div>

    <h2 class="text-center mb-4">Existing Packages</h2>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Sl No</th>
                            <th>Title</th>
                            <th>Description</th>
                            <th>Amount</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $i = 0;
                        $selQry = "SELECT * FROM tbl_package WHERE eventmanagement_id='".$_SESSION['eid']."'";
                        $row = $Con->query($selQry);
                        if ($row && $row->num_rows > 0) {
                            while ($data = $row->fetch_assoc()) {
                                $i++;
                        ?>
                        <tr>
                            <td><?php echo $i; ?></td>
                            <td><?php echo $data['package_name']; ?></td>
                            <td><?php echo $data['package_description']; ?></td>
                            <td><?php echo $data['package_rate']; ?></td>
                            <td>
                                <a href="Addpackages.php?did=<?php echo $data['package_id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</a>
                                <a href="Gallery.php?pid=<?php echo $data['package_id']; ?>" class="btn btn-primary btn-sm ms-2">Add Gallery</a>
                            </td>
                        </tr>
                        <?php
                            }
                        } else {
                        ?>
                        <tr>
                            <td colspan="5" class="text-center">No Packages Found</td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php
include("Footer.php");
?>