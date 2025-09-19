<?php
include("../Assets/Connection/Connection.php");
include("Header.php");

$userId = $_SESSION['uid'];

if (isset($_GET['cancel_bid'])) {
    $bookingId = $_GET['cancel_bid'];
    $selQry = "SELECT packagebooking_status, packagebooking_fordate 
               FROM tbl_packagebooking 
               WHERE packagebooking_id='$bookingId' AND user_id='$userId'";
    $row = $Con->query($selQry);
    if ($data = $row->fetch_assoc()) {
        $status = $data['packagebooking_status'];
        $fordate = $data['packagebooking_fordate'];

        if ($status == 0 || $status == 1) {
            $updateQry = "UPDATE tbl_packagebooking SET packagebooking_status=4 WHERE packagebooking_id='$bookingId'";
            if ($Con->query($updateQry)) {
                ?>
                <script>
                    alert("Booking cancelled successfully. Amount will be refunded in a few days. A small amount will be taken as a service charge.");
                    window.location="MyBooking.php";
                </script>
                <?php
            }
        } elseif ($status == 3) {
            $fordateObj = new DateTime($fordate);
            $today = new DateTime(date("Y-m-d"));
            $interval = $today->diff($fordateObj);
            if ($interval->days >= 5 && $interval->invert == 0) {
                $updateQry = "UPDATE tbl_packagebooking SET packagebooking_status=4 WHERE packagebooking_id='$bookingId'";
                if ($Con->query($updateQry)) {
                    ?>
                    <script>
                        alert("Booking cancelled successfully. Amount will be refunded in a few days. A small amount will be taken as a service charge.");
                        window.location="MyBooking.php";
                    </script>
                    <?php
                }
            } else {
                ?>
                <script>
                    alert("Cancellation not allowed. Bookings can only be cancelled at least 5 days before the event date.");
                    window.location="MyBooking.php";
                </script>
                <?php
            }
        } else {
            ?>
            <script>
                alert("Cancellation not allowed for this booking status");
                window.location="MyBooking.php";
            </script>
            <?php
        }
    }
}
?>

<div class="container my-5">
    <h1 class="text-center mb-4">My Bookings</h1>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>SI No</th>
                            <th>Package Details</th>
                            <th>Booking Date</th>
                            <th>For Date</th>
                            <th>Amount</th>
                            <th>Service</th>
                            <th>Event Management</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $i = 0;
                        $selQry = "SELECT *
                                   FROM tbl_packagebooking pb 
                                   INNER JOIN tbl_package p ON pb.package_id=p.package_id 
                                   INNER JOIN tbl_event e ON pb.event_id=e.event_id 
                                   LEFT JOIN tbl_managementservice m ON pb.managementservice_id=m.managementservice_id 
                                   LEFT JOIN tbl_servicetype s ON m.servicetype_id=s.servicetype_id 
                                   INNER JOIN tbl_eventmanagement em ON p.eventmanagement_id=em.eventmanagement_id 
                                   WHERE pb.user_id='$userId'";
                        $row = $Con->query($selQry);
                        if ($row && $row->num_rows > 0) {
                            while ($data = $row->fetch_assoc()) {
                                $i++;
                                ?>
                                <tr>
                                    <td><?php echo $i; ?></td>
                                    <td>
                                        <?php echo $data['package_name']; ?><br>
                                        <?php echo $data['package_description']; ?><br>
                                        <?php echo $data['event_name']; ?>
                                    </td>
                                    <td><?php echo $data['packagebooking_date']; ?></td>
                                    <td><?php echo $data['packagebooking_fordate']; ?></td>
                                    <td><?php echo $data['packagebooking_amount']; ?></td>
                                    <td>
                                        <?php 
                                        echo ($data['servicetype_name'] && $data['managementservice_details']) 
                                             ? $data['servicetype_name'] . ': ' . $data['managementservice_details'] 
                                             : "None";
                                        ?>
                                    </td>
                                    <td>
                                        <?php echo $data['eventmanagement_name']; ?><br>
                                        <?php echo $data['eventmanagement_contact']; ?>
                                    </td>
                                    <td>
                                        <?php
                                        $statusLabels = [0 => "Pending", 1 => "Accepted", 2 => "Rejected", 3 => "Payment Completed", 4 => "Cancelled"];
                                        echo $statusLabels[$data['packagebooking_status']] ?? "Unknown";

                                        if ($data['packagebooking_status'] == 0 || $data['packagebooking_status'] == 1) {
                                            echo '<br><a href="MyBooking.php?cancel_bid='.$data['packagebooking_id'].'" class="btn btn-danger btn-sm" onclick="return confirm(\'Are you sure you want to cancel this booking?\');">Cancel</a>';
                                            if ($data['packagebooking_status'] == 1) {
                                                echo '<br><a href="Payment.php?bid='.$data['packagebooking_id'].'" class="btn btn-primary btn-sm">Payment</a>';
                                            }
                                        } elseif ($data['packagebooking_status'] == 3) {
                                            echo '<br><a href="Rating.php?eid='.$data['eventmanagement_id'].'" class="btn btn-info btn-sm">Rating</a>';
                                            $fordateObj = new DateTime($data['packagebooking_fordate']);
                                            $today = new DateTime(date("Y-m-d"));
                                            $interval = $today->diff($fordateObj);
                                            if ($interval->days >= 5 && $interval->invert == 0) {
                                                echo '<br><a href="MyBooking.php?cancel_bid='.$data['packagebooking_id'].'" class="btn btn-danger btn-sm" onclick="return confirm(\'Are you sure you want to cancel this booking?\');">Cancel</a>';
                                            }
                                        }
                                        ?>
                                    </td>
                                </tr>
                                <?php
                            }
                        } else {
                            ?>
                            <tr>
                                <td colspan="8" class="text-center">No Bookings Found</td>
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