<?php
include("../Assets/Connection/Connection.php");
session_start();
include("Header.php");
?>

<div class="container mt-4">

    <h2 class="text-center mb-4">User Complaints - Pending</h2>
    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>SI.NO</th>
                    <th>User Name</th>
                    <th>Email</th>
                    <th>Title</th>
                    <th>Content</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $i = 0;
                $selqry = "SELECT * 
                           FROM tbl_complaint c 
                           INNER JOIN tbl_user u ON c.user_id = u.user_id 
                           WHERE c.complaint_status = 0
                           ORDER BY c.complaint_date DESC";
                $result = $Con->query($selqry);
                if ($result && $result->num_rows > 0) {
                    while ($data = $result->fetch_assoc()) {
                        $i++;
                        ?>
                        <tr>
                            <td><?php echo $i ?></td>
                            <td><?php echo $data['user_name'] ?></td>
                            <td><?php echo $data['user_email'] ?></td>
                            <td><?php echo $data['complaint_title'] ?></td>
                            <td><?php echo $data['complaint_content'] ?></td>
                            <td><a href="Reply.php?cid=<?php echo $data['complaint_id'] ?>" class="btn btn-sm btn-primary">Reply</a></td>
                        </tr>
                        <?php
                    }
                } else {
                    echo "<tr><td colspan='6' class='text-center'>No pending user complaints</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <h2 class="text-center mb-4 mt-5">User Complaints - Replied</h2>
    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>SI.NO</th>
                    <th>User Name</th>
                    <th>Email</th>
                    <th>Title</th>
                    <th>Content</th>
                    <th>Reply</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $i = 0;
                $selqry = "SELECT * 
                           FROM tbl_complaint c 
                           INNER JOIN tbl_user u ON c.user_id = u.user_id 
                           WHERE c.complaint_status = 1
                           ORDER BY c.complaint_date DESC";
                $result = $Con->query($selqry);
                if ($result && $result->num_rows > 0) {
                    while ($data = $result->fetch_assoc()) {
                        $i++;
                        ?>
                        <tr>
                            <td><?php echo $i ?></td>
                            <td><?php echo $data['user_name'] ?></td>
                            <td><?php echo $data['user_email'] ?></td>
                            <td><?php echo $data['complaint_title'] ?></td>
                            <td><?php echo $data['complaint_content'] ?></td>
                            <td><?php echo $data['complaint_reply'] ?></td>
                        </tr>
                        <?php
                    }
                } else {
                    echo "<tr><td colspan='6' class='text-center'>No replied user complaints</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <h2 class="text-center mb-4 mt-5">Event Management Complaints - Pending</h2>
    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>SI.NO</th>
                    <th>Event Management Name</th>
                    <th>Email</th>
                    <th>Title</th>
                    <th>Content</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $i = 0;
                $selqry = "SELECT * 
                           FROM tbl_complaint c 
                           INNER JOIN tbl_eventmanagement em ON c.eventmanagement_id = em.eventmanagement_id
                           WHERE c.complaint_status = 0
                           ORDER BY c.complaint_date DESC";
                $result = $Con->query($selqry);
                if ($result && $result->num_rows > 0) {
                    while ($data = $result->fetch_assoc()) {
                        $i++;
                        ?>
                        <tr>
                            <td><?php echo $i ?></td>
                            <td><?php echo $data['eventmanagement_name'] ?></td>
                            <td><?php echo $data['eventmanagement_email'] ?></td>
                            <td><?php echo $data['complaint_title'] ?></td>
                            <td><?php echo $data['complaint_content'] ?></td>
                            <td><a href="Reply.php?cid=<?php echo $data['complaint_id'] ?>" class="btn btn-sm btn-primary">Reply</a></td>
                        </tr>
                        <?php
                    }
                } else {
                    echo "<tr><td colspan='6' class='text-center'>No pending event management complaints</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <h2 class="text-center mb-4 mt-5">Event Management Complaints - Replied</h2>
    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>SI.NO</th>
                    <th>Event Management Name</th>
                    <th>Email</th>
                    <th>Title</th>
                    <th>Content</th>
                    <th>Reply</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $i = 0;
                $selqry = "SELECT * 
                           FROM tbl_complaint c 
                           INNER JOIN tbl_eventmanagement em ON c.eventmanagement_id = em.eventmanagement_id
                           WHERE c.complaint_status = 1
                           ORDER BY c.complaint_date DESC";
                $result = $Con->query($selqry);
                if ($result && $result->num_rows > 0) {
                    while ($data = $result->fetch_assoc()) {
                        $i++;
                        ?>
                        <tr>
                            <td><?php echo $i ?></td>
                            <td><?php echo $data['eventmanagement_name'] ?></td>
                            <td><?php echo $data['eventmanagement_email'] ?></td>
                            <td><?php echo $data['complaint_title'] ?></td>
                            <td><?php echo $data['complaint_content'] ?></td>
                            <td><?php echo $data['complaint_reply'] ?></td>
                        </tr>
                        <?php
                    }
                } else {
                    echo "<tr><td colspan='6' class='text-center'>No replied event management complaints</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

</div>

<?php include("Footer.php"); ?>
