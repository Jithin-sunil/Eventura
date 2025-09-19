<?php
include("../Assets/Connection/Connection.php");
include("Header.php");

$eventmanagementId = "";
$packageId = "";
$packageRate = 0;

if (isset($_GET['Eid']) && isset($_GET['Pid'])) {
    $eventmanagementId = $_GET['Eid'];
    $packageId = $_GET['Pid'];

    $selQry = "select * from tbl_eventmanagement where eventmanagement_id='$eventmanagementId' and eventmanagement_status=1";
    $row = $Con->query($selQry);
    if (!$row) {
        ?>
        <script>
            alert("Query Failed");
            window.location="ViewEventManagements.php";
        </script>
        <?php
        exit();
    }
    if (!$row->fetch_assoc()) {
        ?>
        <script>
            alert("Invalid or Unverified Event Management ID");
            window.location="ViewEventManagements.php";
        </script>
        <?php
        exit();
    }

    $selQry = "select package_rate from tbl_package where package_id='$packageId' and eventmanagement_id='$eventmanagementId'";
    $row = $Con->query($selQry);
    if (!$row) {
        ?>
        <script>
            alert("Query Failed");
            window.location="ViewEventManagementDetails.php?Eid=<?php echo $eventmanagementId; ?>";
        </script>
        <?php
        exit();
    }
    if ($data = $row->fetch_assoc()) {
        $packageRate = $data['package_rate'];
    } else {
        ?>
        <script>
            alert("Invalid Package ID");
            window.location="ViewEventManagementDetails.php?Eid=<?php echo $eventmanagementId; ?>";
        </script>
        <?php
        exit();
    }
} else {
    ?>
    <script>
        alert("No Event Management or Package Selected");
        window.location="ViewEventManagements.php";
    </script>
    <?php
    exit();
}

if (isset($_POST['btn_submit'])) {
    $fordate = $_POST['txt_fordate'];
    $eventId = $_POST['sel_event'];
    $managementserviceId = $_POST['sel_service'];

    if (empty($fordate) || empty($eventId)) {
        ?>
        <script>
            alert("Date and Event are required");
            window.location="BookPackage.php?Eid=<?php echo $eventmanagementId; ?>&Pid=<?php echo $packageId; ?>";
        </script>
        <?php
    } else {
        $totalAmount = $packageRate;
        $serviceRate = 0;

        if (!empty($managementserviceId)) {
            $serviceQry = "select managementservice_rate from tbl_managementservice where managementservice_id='$managementserviceId' and eventmanagement_id='$eventmanagementId'";
            $serviceRow = $Con->query($serviceQry);
            if (!$serviceRow || $serviceRow->num_rows == 0) {
                ?>
                <script>
                    alert("Invalid Management Service");
                    window.location="BookPackage.php?Eid=<?php echo $eventmanagementId; ?>&Pid=<?php echo $packageId; ?>";
                </script>
                <?php
                exit();
            }
            $serviceData = $serviceRow->fetch_assoc();
            $serviceRate = $serviceData['managementservice_rate'];
            $totalAmount = $packageRate + $serviceRate;
        }

        $checkQry = "select * from tbl_packagebooking 
                     where package_id='$packageId' and user_id='".$_SESSION['uid']."' 
                     and packagebooking_fordate='$fordate' and event_id='$eventId'";
        $checkRow = $Con->query($checkQry);
        if ($checkRow && $checkRow->num_rows > 0) {
            ?>
            <script>
                alert("Booking already exists for this package, event, and date");
                window.location="BookPackage.php?Eid=<?php echo $eventmanagementId; ?>&Pid=<?php echo $packageId; ?>";
            </script>
            <?php
        } else {
            $managementserviceIdValue = !empty($managementserviceId) ? "'$managementserviceId'" : "NULL";
            $insQry = "insert into tbl_packagebooking (package_id, user_id, packagebooking_date, packagebooking_status, packagebooking_fordate, packagebooking_amount, event_id, managementservice_id) 
                       values ('$packageId', '".$_SESSION['uid']."', '".date("Y-m-d")."', 0, '$fordate', '$totalAmount', '$eventId', $managementserviceIdValue)";
            if ($Con->query($insQry)) {
                ?>
                <script>
                    alert("Booking Submitted Successfully");
                    window.location="ViewEventManagementDetails.php?Eid=<?php echo $eventmanagementId; ?>";
                </script>
                <?php
            } else {
                ?>
                <script>
                    alert("Error Submitting Booking");
                    window.location="BookPackage.php?Eid=<?php echo $eventmanagementId; ?>&Pid=<?php echo $packageId; ?>";
                </script>
                <?php
            }
        }
    }
}
?>

<div class="container my-5">
    <h1 class="text-center mb-4">Book Package</h1>

    <div class="card shadow-sm mb-5">
        <div class="card-body">
            <form id="form1" name="form1" method="post" action="">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="txt_fordate" class="form-label">For Date</label>
                        <input type="date" name="txt_fordate" id="txt_fordate" class="form-control" required min="<?php echo date('Y-m-d'); ?>">
                    </div>
                    <div class="col-md-6">
                        <label for="sel_event" class="form-label">Event</label>
                        <select name="sel_event" id="sel_event" class="form-select" required>
                            <option value="">---Select---</option>
                            <?php
                            $eventQry = "select * from tbl_event";
                            $eventRow = $Con->query($eventQry);
                            if ($eventRow) {
                                while ($eventData = $eventRow->fetch_assoc()) {
                                    ?>
                                    <option value="<?php echo $eventData['event_id']; ?>">
                                        <?php echo $eventData['event_name']; ?>
                                    </option>
                                    <?php
                                }
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="sel_service" class="form-label">Management Service</label>
                        <select name="sel_service" id="sel_service" class="form-select">
                            <option value="">---Select (Optional)---</option>
                            <?php
                            $serviceQry = "select m.*, s.servicetype_name 
                                           from tbl_managementservice m 
                                           inner join tbl_servicetype s on m.servicetype_id=s.servicetype_id 
                                           where m.eventmanagement_id='$eventmanagementId'";
                            $serviceRow = $Con->query($serviceQry);
                            if ($serviceRow) {
                                while ($serviceData = $serviceRow->fetch_assoc()) {
                                    ?>
                                    <option value="<?php echo $serviceData['managementservice_id']; ?>" data-rate="<?php echo $serviceData['managementservice_rate']; ?>">
                                        <?php echo $serviceData['servicetype_name']; ?> (<?php echo $serviceData['managementservice_rate']; ?>)
                                    </option>
                                    <?php
                                }
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="total-amount" class="form-label">Total Amount</label>
                        <p class="form-control total-amount" id="total-amount"><?php echo $packageRate; ?></p>
                    </div>
                    <div class="col-12 text-center">
                        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" class="btn btn-primary">
                    </div>
                </div>
            </form>
        </div>
    </div>

    
</div>

<script src="../Assets/JQ/jQuery.js"></script>
<script>
    document.getElementById('sel_service').addEventListener('change', function() {
        var packageRate = parseFloat(<?php echo $packageRate; ?>);
        var serviceRate = this.value ? parseFloat(this.options[this.selectedIndex].getAttribute('data-rate')) : 0;
        var totalAmount = packageRate + serviceRate;
        document.getElementById('total-amount').textContent = totalAmount.toFixed(2);
    });
</script>

<?php
include("Footer.php");
?>