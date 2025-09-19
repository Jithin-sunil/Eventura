<?php
include("../Assets/Connection/Connection.php");
include("Header.php");

$userId = $_SESSION['uid'];

if (isset($_GET['Cid'])) {
    $booking_id = $_GET['Cid'];
    $query = "SELECT custombooking_status 
              FROM tbl_custombooking 
              WHERE custombooking_id='$booking_id' AND user_id='$userId'";
    $result = $Con->query($query);
    if ($data = $result->fetch_assoc()) {
        if ($data['custombooking_status'] == 0) {
            $update = "UPDATE tbl_custombooking SET custombooking_status=4 WHERE custombooking_id='$booking_id'";
            if ($Con->query($update)) {
                echo "<script>alert('Booking cancelled'); window.location='MyCustomBooking.php';</script>";
            }
        } else {
            echo "<script>alert('Booking cannot be cancelled'); window.location='MyCustomBooking.php';</script>";
        }
    } else {
        echo "<script>alert('Invalid booking'); window.location='MyCustomBooking.php';</script>";
    }
}
?>

<div class="container my-5">
    <h1 class="text-center mb-4">My Custom Bookings</h1>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>SI No</th>
                            <th>Event Management</th>
                            <th>Event</th>
                            <th>Booking Date</th>
                            <th>For Date</th>
                            <th>Description</th>
                            <th>Services</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $i = 0;
                        $query = "SELECT cb.*, em.eventmanagement_name, e.event_name 
                                  FROM tbl_custombooking cb 
                                  JOIN tbl_eventmanagement em ON cb.eventmanagement_id=em.eventmanagement_id 
                                  JOIN tbl_event e ON cb.event_id=e.event_id 
                                  WHERE cb.user_id='$userId'";
                        $result = $Con->query($query);
                        if ($result && $result->num_rows > 0) {
                            while ($data = $result->fetch_assoc()) {
                                $i++;
                                $services = "None";
                                if ($data['custombooking_services'] != 0) {
                                    $service_query = "SELECT m.managementservice_details, s.servicetype_name 
                                                      FROM tbl_managementservice m 
                                                      JOIN tbl_servicetype s ON m.servicetype_id=s.servicetype_id 
                                                      WHERE m.managementservice_id='".$data['custombooking_services']."'";
                                    $service_result = $Con->query($service_query);
                                    if ($service_result && $service_result->num_rows > 0) {
                                        $service_data = $service_result->fetch_assoc();
                                        $services = $service_data['servicetype_name'] . ': ' . $service_data['managementservice_details'];
                                    }
                                }
                                ?>
                                <tr>
                                    <td><?php echo $i; ?></td>
                                    <td><?php echo $data['eventmanagement_name']; ?></td>
                                    <td><?php echo $data['event_name']; ?></td>
                                    <td><?php echo $data['custombooking_date']; ?></td>
                                    <td><?php echo $data['custombooking_fordate']; ?></td>
                                    <td><?php echo $data['custombooking_description']; ?></td>
                                    <td><?php echo $services; ?></td>
                                    <td><?php echo number_format($data['custombooking_amount'], 2); ?></td>
                                    <td>
                                        <?php
                                        $statusLabels = [
                                            0 => "Pending",
                                            1 => "Accepted",
                                            2 => "Rejected",
                                            3 => "Payment Completed",
                                            4 => "Cancelled",
                                            5 => "Completed"
                                        ];
                                        echo $statusLabels[$data['custombooking_status']] ?? "Unknown";
                                        ?>
                                    </td>
                                    <td>
                                        <?php
                                        if ($data['custombooking_status'] == 0) {
                                            echo "<a href='MyCustomBooking.php?Cid=".$data['custombooking_id']."' class='btn btn-danger btn-sm' onclick='return confirm(\"Cancel this booking?\")'>Cancel</a>";
                                        } elseif ($data['custombooking_status'] == 1) {
                                            echo "<a href='Payment.php?cid=".$data['custombooking_id']."' class='btn btn-primary btn-sm'>Pay Now</a>";
                                        } elseif ($data['custombooking_status'] >= 3) {
                                            echo "<a href='Rating.php?eid=".$data['eventmanagement_id']."' class='btn btn-info btn-sm'>Rate</a>";
                                        }
                                        ?>
                                    </td>
                                </tr>
                                <?php
                            }
                        } else {
                            echo "<tr><td colspan='10' class='text-center'>No custom bookings found</td></tr>";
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