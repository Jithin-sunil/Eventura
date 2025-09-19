<?php
include("../Assets/Connection/Connection.php");
include("Header.php");

if (!isset($_SESSION['uid'])) {
    ?>
    <script>
        alert("User not logged in");
        window.location="ViewEventManagements.php";
    </script>
    <?php
    exit();
}

$eventmanagementId = "";
if (isset($_GET['Eid'])) {
    $eventmanagementId = $_GET['Eid'];
    $selQry = "select * from tbl_eventmanagement where eventmanagement_id='$eventmanagementId' and eventmanagement_status=1";
    $row = $Con->query($selQry);
    if (!$row || $row->num_rows == 0) {
        ?>
        <script>
            alert("Invalid or Unverified Event Management ID");
            window.location="ViewEventManagements.php";
        </script>
        <?php
        exit();
    }
} else {
    ?>
    <script>
        alert("No Event Management Selected");
        window.location="ViewEventManagements.php";
    </script>
    <?php
    exit();
}

if (isset($_POST['btn_submit'])) {
    $fordate = $Con->real_escape_string($_POST['txt_fordate']);
    $description = $Con->real_escape_string($_POST['txt_description']);
    $eventId = (int) $_POST['sel_event'];
    $services = isset($_POST['sel_service']) ? $_POST['sel_service'] : [];
    $serviceIds = !empty($services) ? implode(',', array_map('intval', $services)) : '';

    if (empty($fordate) || empty($description) || empty($eventId)) {
        ?>
        <script>
            alert("Date, Description, and Event are required");
            window.location="CustomBooking.php?Eid=<?php echo $eventmanagementId; ?>";
        </script>
        <?php
    } else {
        if (!empty($services)) {
            $serviceIdsStr = implode(',', array_map('intval', $services));
            $serviceQry = "select count(*) as count 
                           from tbl_managementservice 
                           where managementservice_id in ($serviceIdsStr) and eventmanagement_id='$eventmanagementId'";
            $serviceRow = $Con->query($serviceQry);
            if ($serviceRow && $serviceData = $serviceRow->fetch_assoc()) {
                if ($serviceData['count'] != count($services)) {
                    ?>
                    <script>
                        alert("Invalid Management Services");
                        window.location="CustomBooking.php?Eid=<?php echo $eventmanagementId; ?>";
                    </script>
                    <?php
                    exit();
                }
            } else {
                ?>
                <script>
                    alert("Error validating services");
                    window.location="CustomBooking.php?Eid=<?php echo $eventmanagementId; ?>";
                </script>
                <?php
                exit();
            }
        }

        $checkQry = "select * from tbl_custombooking 
                     where eventmanagement_id='$eventmanagementId' and user_id='".$_SESSION['uid']."' 
                     and custombooking_fordate='$fordate' and event_id='$eventId'";
        $checkRow = $Con->query($checkQry);
        if ($checkRow && $checkRow->num_rows > 0) {
            ?>
            <script>
                alert("Booking already exists for this event management, event, and date");
                window.location="CustomBooking.php?Eid=<?php echo $eventmanagementId; ?>";
            </script>
            <?php
        } else {
            $serviceIdsValue = !empty($serviceIds) ? "'$serviceIds'" : "NULL";
            $insQry = "insert into tbl_custombooking 
                       (eventmanagement_id, user_id, event_id, custombooking_date, custombooking_fordate, custombooking_description, custombooking_amount, custombooking_status, custombooking_services) 
                       values 
                       ('$eventmanagementId', '".$_SESSION['uid']."', '$eventId', CURDATE(), '$fordate', '$description', '0.00', 0, $serviceIdsValue)";
            if ($Con->query($insQry)) {
                ?>
                <script>
                    alert("Custom Booking Submitted Successfully");
                    window.location="ViewEventManagementDetails.php?Eid=<?php echo $eventmanagementId; ?>";
                </script>
                <?php
            } else {
                ?>
                <script>
                    alert("Error Submitting Booking");
                    window.location="CustomBooking.php?Eid=<?php echo $eventmanagementId; ?>";
                </script>
                <?php
            }
        }
    }
}
?>

<div class="container my-5">
    <h1 class="text-center mb-4">Custom Booking</h1>

    <div class="card shadow-sm mb-5">
        <div class="card-body">
            <form method="post">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="txt_fordate" class="form-label">To Date</label>
                        <input type="date" name="txt_fordate" id="txt_fordate" class="form-control" required min="<?php echo date('Y-m-d'); ?>">
                    </div>
                    <div class="col-md-6">
                        <label for="txt_description" class="form-label">Description</label>
                        <textarea name="txt_description" id="txt_description" class="form-control" required placeholder="Enter booking description"></textarea>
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
                        <label for="sel_service" class="form-label">Management Services</label>
                        <select name="sel_service[]" id="sel_service" class="form-select" multiple size="5">
                            <?php
                            $serviceQry = "select m.*, s.servicetype_name 
                                           from tbl_managementservice m 
                                           inner join tbl_servicetype s on m.servicetype_id=s.servicetype_id 
                                           where m.eventmanagement_id='$eventmanagementId'";
                            $serviceRow = $Con->query($serviceQry);
                            if ($serviceRow) {
                                while ($serviceData = $serviceRow->fetch_assoc()) {
                                    ?>
                                    <option value="<?php echo $serviceData['managementservice_id']; ?>">
                                        <?php echo $serviceData['servicetype_name']; ?>: <?php echo $serviceData['managementservice_details']; ?>
                                    </option>
                                    <?php
                                }
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col-12 text-center">
                        <input type="submit" name="btn_submit" value="Submit" class="btn btn-primary">
                    </div>
                </div>
            </form>
        </div>
    </div>

   
</div>

<?php
include("Footer.php");
?>