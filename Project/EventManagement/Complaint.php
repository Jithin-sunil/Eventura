<?php
include("../Assets/Connection/Connection.php");
include("Header.php");

// Handle delete complaint
if (isset($_GET['del_id'])) {
    $complaintId = $_GET['del_id'];
    $selQry = "SELECT complaint_status FROM tbl_complaint WHERE complaint_id = '$complaintId' AND eventmanagement_id = '".$_SESSION['eid']."'";
    $row = $Con->query($selQry);
    if ($data = $row->fetch_assoc()) {
        if ($data['complaint_status'] == 0) {
            $delQry = "DELETE FROM tbl_complaint WHERE complaint_id = '$complaintId' AND eventmanagement_id = '".$_SESSION['eid']."'";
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
    $userId = $_SESSION['eid'];

    if (!empty($title) && !empty($content)) {
        $insQry = "INSERT INTO tbl_complaint(complaint_title, complaint_content, eventmanagement_id, complaint_date) 
                   VALUES ('$title', '$content', '$userId', CURDATE())";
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
    } else {
        ?>
        <script>
            alert("Title and content cannot be empty");
        </script>
        <?php
    }
}
?>

<div class="container my-5">
    <h3 class="text-center mb-4">File a New Complaint</h3>
    <div class="row justify-content-center mb-5">
        <div class="col-12 col-md-8 col-lg-6">
            <div class="card">
                <div class="card-body">
                    <form method="post">
                        <div class="mb-3">
                            <label for="txt_title" class="form-label">Title</label>
                            <input type="text" name="txt_title" id="txt_title" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="txt_content" class="form-label">Content</label>
                            <textarea name="txt_content" id="txt_content" class="form-control" rows="4" required></textarea>
                        </div>
                        <div class="text-center">
                            <input type="submit" name="btn_submit" value="Submit Complaint" class="btn btn-primary">
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <h3 class="text-center mb-4">My Complaints</h3>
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
                $selQry = "SELECT * FROM tbl_complaint WHERE eventmanagement_id = '".$_SESSION['eid']."' ORDER BY complaint_date DESC";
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
                                <?php echo $data['complaint_status'] == 0 ? "Not Replied Yet" : $data['complaint_reply']; ?>
                            </td>
                            <td>
                                <?php if ($data['complaint_status'] == 0) { ?>
                                    <a href="Complaint.php?del_id=<?php echo $data['complaint_id']; ?>" 
                                       class="btn btn-danger btn-sm" 
                                       onclick="return confirm('Are you sure you want to delete this complaint?');">Delete</a>
                                <?php } else { ?>
                                    <span class="text-success">Replied</span>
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

<?php include("Footer.php"); ?>