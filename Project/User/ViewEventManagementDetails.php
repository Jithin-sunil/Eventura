<?php
include("../Assets/Connection/Connection.php");
include("Header.php");

$eventmanagementId = "";
$eventmanagementName = "";
$eventmanagementEmail = "";
$eventmanagementContact = "";
$eventmanagementAddress = "";
$eventmanagementPhoto = "";

if (isset($_GET['Eid'])) {
    $eventmanagementId = $_GET['Eid'];
    $selQry = "SELECT * FROM tbl_eventmanagement WHERE eventmanagement_id='$eventmanagementId' AND eventmanagement_status=1";
    $row = $Con->query($selQry);
    if (!$row) {
        echo "<script>alert('Query Failed'); window.location='ViewEventManagementForUser.php';</script>";
        exit();
    }
    if ($data = $row->fetch_assoc()) {
        $eventmanagementName = $data['eventmanagement_name'];
        $eventmanagementEmail = $data['eventmanagement_email'];
        $eventmanagementContact = $data['eventmanagement_contact'];
        $eventmanagementAddress = $data['eventmanagement_address'];
        $eventmanagementPhoto = $data['eventmanagement_photo'];
    } else {
        echo "<script>alert('Invalid or Unverified Event Management ID'); window.location='ViewEventManagementForUser.php';</script>";
        exit();
    }
} else {
    echo "<script>alert('No Event Management Selected'); window.location='ViewEventManagementForUser.php';</script>";
    exit();
}

// Fetch rating
$average_rating = 0;
$total_review = 0;
$ratingQry = "SELECT AVG(rating_data) as avg_rate, COUNT(rating_id) as count_rate 
              FROM tbl_rating 
              WHERE eventmanagement_id='$eventmanagementId'";
$ratingRow = $Con->query($ratingQry);
if ($ratingRow) {
    $ratingData = $ratingRow->fetch_assoc();
    if ($ratingData['count_rate'] > 0) {
        $average_rating = $ratingData['avg_rate'];
        $total_review = $ratingData['count_rate'];
    }
}
?>

<div class="container my-5">
    <h1 class="text-center mb-4">Event Management Details</h1>

    <div class="card mb-5 shadow-sm">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <p><strong>Name:</strong> <?php echo $eventmanagementName; ?></p>
                    <p><strong>Email:</strong> <?php echo $eventmanagementEmail; ?></p>
                    <p><strong>Contact:</strong> <?php echo $eventmanagementContact; ?></p>
                    <p><strong>Address:</strong> <?php echo $eventmanagementAddress; ?></p>
                </div>
                <div class="col-md-6 text-center">
                    <p><strong>Photo:</strong></p>
                    <?php
                    if ($eventmanagementPhoto && file_exists("../Assets/Files/EventManagement/Photo/$eventmanagementPhoto")) {
                        echo '<img src="../Assets/Files/EventManagement/Photo/'.$eventmanagementPhoto.'" class="img-fluid rounded" style="max-width: 200px; max-height: 200px;" alt="Event Management Photo" />';
                    } else {
                        echo '<p>No Photo Available</p>';
                    }
                    ?>
                </div>
                <div class="col-12 text-center">
                    <p><strong>Rating:</strong></p>
                    <?php
                    $full_stars = floor($average_rating);
                    $decimal_part = $average_rating - $full_stars;
                    for ($s = 1; $s <= 5; $s++) {
                        if ($s <= $full_stars) {
                            echo '<i class="fas fa-star" style="color:#FFC107"></i>';
                        } elseif ($s == ($full_stars + 1) && $decimal_part >= 0.25) {
                            echo '<i class="fas fa-star-half-alt" style="color:#FFC107"></i>';
                        } else {
                            echo '<i class="far fa-star" style="color:#999"></i>';
                        }
                    }
                    ?>
                    <br />
                    <span style="font-size:12px; color:#555;"><?php echo number_format($average_rating,1).' ('.$total_review.' reviews)'; ?></span>
                </div>
            </div>
        </div>
    </div>

    <h2 class="text-center mb-4">Services</h2>
    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>SI No</th>
                    <th>Service Type</th>
                    <th>Details</th>
                    <th>Rate</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $i = 0;
                $selQry = "SELECT m.*, s.servicetype_name 
                           FROM tbl_managementservice m 
                           INNER JOIN tbl_servicetype s ON m.servicetype_id=s.servicetype_id 
                           WHERE m.eventmanagement_id='$eventmanagementId'";
                $row = $Con->query($selQry);
                if (!$row || $row->num_rows == 0) {
                    echo '<tr><td colspan="4" class="text-center">No Services Found</td></tr>';
                } else {
                    while ($data = $row->fetch_assoc()) {
                        $i++;
                        echo '<tr>
                                <td>'.$i.'</td>
                                <td>'.$data['servicetype_name'].'</td>
                                <td>'.$data['managementservice_details'].'</td>
                                <td>'.$data['managementservice_rate'].'</td>
                              </tr>';
                    }
                }
                ?>
            </tbody>
        </table>
    </div>

    <h2 class="text-center mb-4">Packages</h2>
    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>SI No</th>
                    <th>Package Name</th>
                    <th>Description</th>
                    <th>Rate</th>
                    <th>Gallery</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $i = 0;
                $selQry = "SELECT * FROM tbl_package WHERE eventmanagement_id='$eventmanagementId'";
                $row = $Con->query($selQry);
                if (!$row || $row->num_rows == 0) {
                    echo '<tr><td colspan="6" class="text-center">No Packages Found</td></tr>';
                } else {
                    while ($data = $row->fetch_assoc()) {
                        $i++;
                        echo '<tr>
                                <td>'.$i.'</td>
                                <td>'.$data['package_name'].'</td>
                                <td>'.$data['package_description'].'</td>
                                <td>'.$data['package_rate'].'</td>
                                <td>';
                        $galleryQry = "SELECT * FROM tbl_gallery WHERE package_id='".$data['package_id']."'";
                        $galleryRow = $Con->query($galleryQry);
                        if ($galleryRow && $galleryRow->num_rows > 0) {
                            while ($galleryData = $galleryRow->fetch_assoc()) {
                                if (file_exists("../Assets/Files/EventManagement/Photo/".$galleryData['gallery_file'])) {
                                    echo '<img src="../Assets/Files/EventManagement/Photo/'.$galleryData['gallery_file'].'" class="img-thumbnail" style="width: 50px; height: 50px;" />';
                                }
                            }
                        } else {
                            echo 'No Images';
                        }
                        echo '</td>
                              <td><a href="BookPackage.php?Eid='.$eventmanagementId.'&Pid='.$data['package_id'].'" class="btn btn-primary btn-sm">Book Now</a></td>
                              </tr>';
                    }
                }
                ?>
            </tbody>
        </table>
    </div>

    <div class="text-center mt-4">
        <a href="CustomBooking.php?Eid=<?php echo $eventmanagementId; ?>" class="btn btn-primary">Create Custom Booking</a>
    </div>
</div>

<?php
include("Footer.php");
?>