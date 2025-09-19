<?php
include("../Assets/Connection/Connection.php");
include("Header.php");

if (isset($_GET['del_id'])) {
    $complaintId = $_GET['del_id'];
    $selQry = "SELECT complaint_status FROM tbl_complaint WHERE complaint_id = '" . $complaintId . "' AND user_id = '" . $_SESSION['uid'] . "'";
    $row = $Con->query($selQry);
    if ($data = $row->fetch_assoc()) {
        if ($data['complaint_status'] == 0) {
            $delQry = "DELETE FROM tbl_complaint WHERE complaint_id = '" . $complaintId . "' AND user_id = '" . $_SESSION['uid'] . "'";
            if ($Con->query($delQry)) {
                ?>
                <script>
                    alert("Complaint deleted successfully");
                    window.location="Complaint.php";
                </script>
                <?php
            } else {
                ?>
                <script>
                    alert("Error deleting complaint");
                    window.location="Complaint.php";
                </script>
                <?php
            }
        } else {
            ?>
            <script>
                alert("Cannot delete a replied complaint");
                window.location="Complaint.php";
            </script>
            <?php
        }
    } else {
        ?>
        <script>
            alert("Invalid or unauthorized complaint ID");
            window.location="Complaint.php";
        </script>
        <?php
    }
}

if (isset($_POST['btn_submit'])) {
    $title = $_POST['txt_title'];
    $content = $_POST['txt_content'];
    $userId = $_SESSION['uid'];

    if (empty($title) || empty($content)) {
        ?>
        <script>
            alert("Title and content cannot be empty");
        </script>
        <?php
    } else {
        $insQry = "INSERT INTO tbl_complaint(complaint_title, complaint_content, user_id, complaint_date) 
                   VALUES ('" . $title . "', '" . $content . "', '" . $userId . "', curdate())";
        if ($Con->query($insQry)) {
            ?>
            <script>
                alert("Complaint submitted successfully");
                window.location="Complaint.php";
            </script>
            <?php
        } else {
            ?>
            <script>
                alert("Failed to submit complaint");
                window.location="Complaint.php";
            </script>
            <?php
        }
    }
}
?>

<div class="container my-5">
    <h3 class="text-center mb-4">File a New Complaint</h3>

    <div class="card shadow-sm mb-5">
        <div class="card-body">
            <form id="form1" name="form1" method="post" action="">
                <div class="row g-3">
                    <div class="col-12">
                        <label for="txt_title" class="form-label">Title</label>
                        <input type="text" name="txt_title" id="txt_title" class="form-control" required>
                    </div>
                    <div class="col-12">
                        <label for="txt_content" class="form-label">Content</label>
                        <textarea name="txt_content" id="txt_content" class="form-control" required rows="4"></textarea>
                    </div>
                    <div class="col-12 text-center">
                        <input type="submit" name="btn_submit" id="btn_submit" value="Submit Complaint" class="btn btn-primary">
                    </div>
                </div>
            </form>
        </div>
    </div>

    <h3 class="text-center mb-4">My Complaints</h3>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>SI No</th>
                            <th>Date</th>
                            <th>Title</th>
                            <th>Content</th>
                            <th>Reply</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $i = 0;
                        $selQry = "SELECT * FROM tbl_complaint WHERE user_id = '" . $_SESSION['uid'] . "' ORDER BY complaint_date DESC";
                        $result = $Con->query($selQry);
                        if ($result->num_rows > 0) {
                            while ($data = $result->fetch_assoc()) {
                                $i++;
                                ?>
                                <tr>
                                    <td><?php echo $i; ?></td>
                                    <td><?php echo date("d-m-Y", strtotime($data['complaint_date'])); ?></td>
                                    <td><?php echo $data['complaint_title']; ?></td>
                                    <td><?php echo $data['complaint_content']; ?></td>
                                    <td>
                                        <?php
                                        if ($data['complaint_status'] == 0) {
                                            echo "Not Replied Yet";
                                        } else {
                                            echo $data['complaint_reply'];
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <?php if ($data['complaint_status'] == 0) { ?>
                                            <a href="Complaint.php?del_id=<?php echo $data['complaint_id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this complaint?');">Delete</a>
                                        <?php } else { ?>
                                            <span class="text-muted">Replied</span>
                                        <?php } ?>
                                    </td>
                                </tr>
                                <?php
                            }
                        } else {
                            ?>
                            <tr>
                                <td colspan="6" class="text-center">No Complaints Found</td>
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