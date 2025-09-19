<?php
include("../Assets/Connection/Connection.php");
include("Header.php");

if (isset($_POST['btn_accept'])) {
    $booking_id = $_POST['booking_id'];
    $amount = $_POST['txt_amount'];
    $advance = $amount / 2;

    $query = "SELECT custombooking_status FROM tbl_custombooking WHERE custombooking_id='$booking_id'";
    $result = $Con->query($query);
    if ($result->num_rows > 0) {
        $data = $result->fetch_assoc();
        if ($data['custombooking_status'] == 0) {
            if (is_numeric($amount) && $amount > 100) {
                $update = "UPDATE tbl_custombooking SET custombooking_status=1, custombooking_amount='$amount', custombooking_advance='$advance' WHERE custombooking_id='$booking_id'";
                $Con->query($update);
                echo "<script>alert('Booking accepted'); window.location='ViewCustomBooking.php';</script>";
            } else {
                echo "<script>alert('Amount must be greater than 100'); window.location='ViewCustomBooking.php';</script>";
            }
        } else {
            echo "<script>alert('Booking is not pending'); window.location='ViewCustomBooking.php';</script>";
        }
    } else {
        echo "<script>alert('Invalid booking'); window.location='ViewCustomBooking.php';</script>";
    }
}

if (isset($_GET['Rid'])) {
    $booking_id = $_GET['Rid'];
    $query = "SELECT custombooking_status FROM tbl_custombooking WHERE custombooking_id='$booking_id'";
    $result = $Con->query($query);
    if ($result->num_rows > 0) {
        $data = $result->fetch_assoc();
        if ($data['custombooking_status'] == 0) {
            $Con->query("UPDATE tbl_custombooking SET custombooking_status=2 WHERE custombooking_id='$booking_id'");
            echo "<script>alert('Booking rejected'); window.location='ViewCustomBooking.php';</script>";
        } else {
            echo "<script>alert('Booking is not pending'); window.location='ViewCustomBooking.php';</script>";
        }
    } else {
        echo "<script>alert('Invalid booking'); window.location='ViewCustomBooking.php';</script>";
    }
}

if (isset($_GET['CompleteId'])) {
    $booking_id = $_GET['CompleteId'];
    $query = "SELECT custombooking_status, custombooking_fordate FROM tbl_custombooking WHERE custombooking_id='$booking_id'";
    $result = $Con->query($query);
    if ($result->num_rows > 0) {
        $data = $result->fetch_assoc();
        if ($data['custombooking_status'] == 3 && $data['custombooking_fordate'] <= date('Y-m-d')) {
            $Con->query("UPDATE tbl_custombooking SET custombooking_status=5 WHERE custombooking_id='$booking_id'");
            echo "<script>alert('Booking completed'); window.location='ViewCustomBooking.php';</script>";
        } else {
            echo "<script>alert('Booking not ready to complete'); window.location='ViewCustomBooking.php';</script>";
        }
    } else {
        echo "<script>alert('Invalid booking'); window.location='ViewCustomBooking.php';</script>";
    }
}
?>

<div class="container my-5">
    <h1 class="text-center mb-4">View Custom Bookings</h1>
    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>SI No</th>
                    <th>User Details</th>
                    <th>Event</th>
                    <th>Booking Date</th>
                    <th>For Date</th>
                    <th>Description</th>
                    <th>Services</th>
                    <th>Amount</th>
                    <th>Advance</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $i = 0;
                $query = "SELECT cb.*, u.user_name, u.user_email, u.user_contact, e.event_name 
                          FROM tbl_custombooking cb 
                          JOIN tbl_user u ON cb.user_id = u.user_id 
                          JOIN tbl_event e ON cb.event_id = e.event_id";
                $result = $Con->query($query);
                if ($result->num_rows > 0) {
                    while ($data = $result->fetch_assoc()) {
                        $i++;
                        $services = "None";
                        if ($data['custombooking_services'] != 0) {
                            $service_query = "SELECT m.managementservice_details, s.servicetype_name 
                                             FROM tbl_managementservice m 
                                             JOIN tbl_servicetype s ON m.servicetype_id = s.servicetype_id 
                                             WHERE m.managementservice_id = '".$data['custombooking_services']."'";
                            $service_result = $Con->query($service_query);
                            if ($service_result->num_rows > 0) {
                                $service_data = $service_result->fetch_assoc();
                                $services = $service_data['servicetype_name'] . ': ' . $service_data['managementservice_details'];
                            }
                        }
                        $statusLabels = [0=>"Pending",1=>"Accepted",2=>"Rejected",3=>"Payment Completed",4=>"Cancelled",5=>"Completed"];
                ?>
                <tr>
                    <td><?php echo $i; ?></td>
                    <td><?php echo $data['user_name'].'<br>'.$data['user_email'].'<br>'.$data['user_contact']; ?></td>
                    <td><?php echo $data['event_name']; ?></td>
                    <td><?php echo $data['custombooking_date']; ?></td>
                    <td><?php echo $data['custombooking_fordate']; ?></td>
                    <td><?php echo $data['custombooking_description']; ?></td>
                    <td><?php echo $services; ?></td>
                    <td><?php echo number_format($data['custombooking_amount'], 2); ?></td>
                    <td><?php echo number_format($data['custombooking_advance'], 2); ?></td>
                    <td><?php echo $statusLabels[$data['custombooking_status']] ?? "Unknown"; ?></td>
                    <td>
                        <?php if ($data['custombooking_status'] == 0) { ?>
                            <form method="post" class="mb-2">
                                <input type="hidden" name="booking_id" value="<?php echo $data['custombooking_id']; ?>">
                                <div class="input-group">
                                    <input type="number" name="txt_amount" class="form-control" placeholder="Enter Amount" required min="101" step="0.01">
                                    <button type="submit" name="btn_accept" class="btn btn-success btn-sm">Accept</button>
                                </div>
                            </form>
                            <a href="ViewCustomBooking.php?Rid=<?php echo $data['custombooking_id']; ?>" class="btn btn-danger btn-sm">Reject</a>
                        <?php } elseif ($data['custombooking_status'] == 3 && $data['custombooking_fordate'] <= date('Y-m-d')) { ?>
                            <a href="ViewCustomBooking.php?CompleteId=<?php echo $data['custombooking_id']; ?>" class="btn btn-primary btn-sm">Complete Booking</a>
                        <?php } ?>
                    </td>
                </tr>
                <?php
                    }
                } else {
                    echo "<tr><td colspan='11' class='text-center'>No bookings found</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php include("Footer.php"); ?>