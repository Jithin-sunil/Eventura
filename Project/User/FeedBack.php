<?php
include("../Assets/Connection/Connection.php");
include("Header.php");

$userId = $_SESSION['uid'];

if (isset($_GET['del_id'])) {
    $feedbackId = $_GET['del_id'];
    $delQry = "DELETE FROM tbl_feedback WHERE feedback_id='$feedbackId'";
    if ($Con->query($delQry)) {
        ?>
        <script>
            alert("Feedback Deleted Successfully!");
            window.location = "FeedBack.php";
        </script>
        <?php
        exit();
    }
}

if (isset($_POST['btn_submit'])) {
    $content = $_POST['txt_content'];

    $insQry = "INSERT INTO tbl_feedback (user_id, feedback_content, feedback_date) 
               VALUES ('$userId', '$content', CURDATE())";
    if ($Con->query($insQry)) {
        ?>
        <script>
            alert("Feedback Submitted Successfully!");
            window.location = "FeedBack.php";
        </script>
        <?php
        exit();
    } 
}
?>

<div class="container my-5">
    <h3 class="text-center mb-4">Provide Your Feedback</h3>

    <div class="card shadow-sm mb-5">
        <div class="card-body">
            <form method="post">
                <div class="row g-3">
                    <div class="col-12">
                        <label for="txt_content" class="form-label">Feedback</label>
                        <textarea name="txt_content" id="txt_content" class="form-control" required rows="4" cols="40"></textarea>
                    </div>
                    <div class="col-12 text-center">
                        <input type="submit" name="btn_submit" value="Submit Feedback" class="btn btn-primary">
                    </div>
                </div>
            </form>
        </div>
    </div>

    <h3 class="text-center mb-4">My Feedback History</h3>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>SI.NO</th>
                            <th>Date</th>
                            <th>Feedback Content</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $i = 0;
                        $selQry = "SELECT * FROM tbl_feedback WHERE user_id='$userId' ORDER BY feedback_date DESC";
                        $result = $Con->query($selQry);
                        if ($result->num_rows > 0) {
                            while ($data = $result->fetch_assoc()) {
                                $i++;
                        ?>
                        <tr>
                            <td><?php echo $i; ?></td>
                            <td><?php echo $data['feedback_date']; ?></td>
                            <td><?php echo $data['feedback_content']; ?></td>
                            <td>
                                <a href="FeedBack.php?del_id=<?php echo $data['feedback_id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this feedback?');">Delete</a>
                            </td>
                        </tr>
                        <?php
                            }
                        } else {
                            ?>
                            <tr><td colspan="4" class="text-center">No Feedback Found</td></tr>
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