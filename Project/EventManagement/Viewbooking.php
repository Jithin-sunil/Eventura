<?php
include("../Assets/Connection/Connection.php");
include("Header.php");

if (isset($_GET['Aid'])) {
    $bookingId = $_GET['Aid'];
    $selQry = "SELECT packagebooking_status 
               FROM tbl_packagebooking pb 
               INNER JOIN tbl_package p ON pb.package_id=p.package_id 
               WHERE pb.packagebooking_id='$bookingId'";
    $row = $Con->query($selQry);
    if ($data = $row->fetch_assoc()) {
        if ($data['packagebooking_status'] == 0) {
            $Con->query("UPDATE tbl_packagebooking SET packagebooking_status=1 WHERE packagebooking_id='$bookingId'");
            echo "<script>alert('Booking accepted successfully'); window.location='ViewBooking.php';</script>";
        } else {
            echo "<script>alert('Booking is no longer pending'); window.location='ViewBooking.php';</script>";
        }
    } else {
        echo "<script>alert('Invalid booking ID'); window.location='ViewBooking.php';</script>";
    }
}

if (isset($_GET['Rid'])) {
    $bookingId = $_GET['Rid'];
    $selQry = "SELECT packagebooking_status 
               FROM tbl_packagebooking pb 
               INNER JOIN tbl_package p ON pb.package_id=p.package_id 
               WHERE pb.packagebooking_id='$bookingId'";
    $row = $Con->query($selQry);
    if ($data = $row->fetch_assoc()) {
        if ($data['packagebooking_status'] == 0) {
            $Con->query("UPDATE tbl_packagebooking SET packagebooking_status=2 WHERE packagebooking_id='$bookingId'");
            echo "<script>alert('Booking rejected successfully'); window.location='ViewBooking.php';</script>";
        } else {
            echo "<script>alert('Booking is no longer pending'); window.location='ViewBooking.php';</script>";
        }
    } else {
        echo "<script>alert('Invalid booking ID'); window.location='ViewBooking.php';</script>";
    }
}
?>

<div class="container my-5">
    <h1 class="text-center mb-4">View Bookings</h1>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>SI No</th>
                            <th>User Details</th>
                            <th>Package Details</th>
                            <th>Booking Date</th>
                            <th>For Date</th>
                            <th>Amount</th>
                            <th>Service</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $i = 0;
                        $selQry = "SELECT pb.*, p.package_name, p.package_description, e.event_name,
                                  u.user_name, u.user_email, u.user_contact,
                                  s.servicetype_name, m.managementservice_details
                           FROM tbl_packagebooking pb
                           INNER JOIN tbl_package p ON pb.package_id=p.package_id
                           INNER JOIN tbl_event e ON pb.event_id=e.event_id
                           INNER JOIN tbl_user u ON pb.user_id=u.user_id
                           LEFT JOIN tbl_managementservice m ON pb.managementservice_id=m.managementservice_id
                           LEFT JOIN tbl_servicetype s ON m.servicetype_id=s.servicetype_id";
                        $row = $Con->query($selQry);
                        if ($row->num_rows > 0) {
                            while ($data = $row->fetch_assoc()) {
                                $i++;
                                $statusLabels = [0 => "Pending", 1 => "Accepted", 2 => "Rejected", 3 => "Payment Completed", 4 => "Cancelled"];
                        ?>
                        <tr>
                            <td><?php echo $i; ?></td>
                            <td>
                                <?php echo $data['user_name']; ?><br>
                                <?php echo $data['user_email']; ?><br>
                                <?php echo $data['user_contact']; ?>
                            </td>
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
                                if ($data['servicetype_name'] && $data['managementservice_details']) {
                                    echo $data['servicetype_name'] . ': ' . $data['managementservice_details'];
                                } else {
                                    echo "None";
                                }
                                ?>
                            </td>
                            <td>
                                <?php
                                echo $statusLabels[$data['packagebooking_status']] ?? "Unknown";
                                if ($data['packagebooking_status'] == 0) {
                                ?>
                                    <br><a href="ViewBooking.php?Aid=<?php echo $data['packagebooking_id']; ?>" class="btn btn-success btn-sm" onclick="return confirm('Accept this booking?');">Accept</a>
                                    <br><a href="ViewBooking.php?Rid=<?php echo $data['packagebooking_id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Reject this booking?');">Reject</a>
                                <?php } ?>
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