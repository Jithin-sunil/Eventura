<?php
include("../Assets/Connection/Connection.php");
include("Header.php");

$eid = isset($_SESSION['eid']) ? $_SESSION['eid'] : 0;

$selQry = "SELECT * 
           FROM tbl_eventmanagement e 
           INNER JOIN tbl_place p ON e.place_id = p.place_id 
           INNER JOIN tbl_district d ON p.district_id = d.district_id 
           WHERE e.eventmanagement_id = '$eid'";
$row = $Con->query($selQry);
$data = $row->fetch_assoc();
?>

<div class="container my-5">
    <h2 class="text-center mb-4">Event Management Profile</h2>
    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-6">
            <div class="card">
                <div class="card-body text-center">
                    <img src="../Assets/Files/EventManagement/Photo/<?php echo $data['eventmanagement_photo']; ?>" class="img-fluid rounded mb-3" alt="Profile Photo" style="max-width: 170px; max-height: 200px;">
                    <table class="table table-borderless">
                        <tr>
                            <td>Name</td>
                            <td><?php echo $data['eventmanagement_name']; ?></td>
                        </tr>
                        <tr>
                            <td>Email</td>
                            <td><?php echo $data['eventmanagement_email']; ?></td>
                        </tr>
                        <tr>
                            <td>Contact</td>
                            <td><?php echo $data['eventmanagement_contact']; ?></td>
                        </tr>
                        <tr>
                            <td>District</td>
                            <td><?php echo $data['district_name']; ?></td>
                        </tr>
                        <tr>
                            <td>Place</td>
                            <td><?php echo $data['place_name']; ?></td>
                        </tr>
                    </table>
                    <div class="mt-3">
                        <a href="EditProfile.php" class="btn btn-primary btn-sm me-2">Edit Profile</a>
                        <a href="ChangePassword.php" class="btn btn-secondary btn-sm">Change Password</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include("Footer.php"); ?>