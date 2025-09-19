<?php
include("../Assets/Connection/Connection.php");
include("Header.php");

$userId = $_SESSION['uid'];

$selQry = "SELECT * FROM tbl_user u 
           INNER JOIN tbl_place p ON u.place_id = p.place_id 
           INNER JOIN tbl_district d ON p.district_id = d.district_id 
           WHERE user_id='$userId'";
$row = $Con->query($selQry);
$data = $row->fetch_assoc();
?>

<div class="container my-5">
    <h1 class="text-center mb-4">My Profile</h1>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="text-center mb-4">
                <img src="../Assets/Files/User/Photo/<?php echo $data['user_photo']; ?>" class="img-fluid rounded" style="max-width: 170px; max-height: 200px;" alt="Profile Photo">
            </div>
            <div class="row g-3">
                <div class="col-12">
                    <p><strong>Name:</strong> <?php echo $data['user_name']; ?></p>
                </div>
                <div class="col-12">
                    <p><strong>Email:</strong> <?php echo $data['user_email']; ?></p>
                </div>
                <div class="col-12">
                    <p><strong>Contact:</strong> <?php echo $data['user_contact']; ?></p>
                </div>
                <div class="col-12">
                    <p><strong>Address:</strong> <?php echo $data['user_address']; ?></p>
                </div>
                <div class="col-12">
                    <p><strong>District:</strong> <?php echo $data['district_name']; ?></p>
                </div>
                <div class="col-12">
                    <p><strong>Place:</strong> <?php echo $data['place_name']; ?></p>
                </div>
                <div class="col-12 text-center">
                    <a href="EditProfile.php" class="btn btn-primary">Edit Profile</a>
                    <a href="ChangePassword.php" class="btn btn-secondary ms-2">Change Password</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
include("Footer.php");
?>