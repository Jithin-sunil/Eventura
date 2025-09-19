<?php
include("../Assets/Connection/Connection.php");
include('Header.php');

$selQry = "SELECT * 
           FROM tbl_feedback f
           LEFT JOIN tbl_user u ON f.user_id = u.user_id
           LEFT JOIN tbl_eventmanagement em ON f.eventmanagement_id = em.eventmanagement_id
           ORDER BY f.feedback_date DESC";
$res = $Con->query($selQry);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>View Feedback - Admin</title>
  <link rel="stylesheet" href="../Assets/Templates/Admin/assets/css/styles.min.css" />
</head>
<body>

  <h2 class="text-center mb-4">📋 User & Event Management Feedbacks</h2>

  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>#</th>
        <th>From</th>
        <th>Type</th>
        <th>Feedback</th>
        <th>Date</th>
      </tr>
    </thead>
    <tbody>
    <?php
    $i = 1;
    if ($res->num_rows > 0) {
        while ($row = $res->fetch_assoc()) {
            $from = $row['user_name'] ?: $row['eventmanagement_name'];
            $type = $row['user_id'] ? "User" : "Event Management";
            $date = date("d-m-Y h:i A", strtotime($row['feedback_date']));
            ?>
            <tr>
              <td align="center"><?php echo $i++; ?></td>
              <td><?php echo $from; ?></td>
              <td align="center"><?php echo $type; ?></td>
              <td><?php echo $row['feedback_content']; ?></td>
              <td align="center"><?php echo $date; ?></td>
            </tr>
            <?php
        }
    } else {
        echo "<tr><td colspan='5' align='center' class='text-muted'>No feedbacks available</td></tr>";
    }
    ?>
    </tbody>
  </table>

</body>
</html>

<?php
include('Footer.php');
?>
