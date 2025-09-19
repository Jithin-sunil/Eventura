<?php
include("../Assets/Connection/Connection.php");
include("Header.php");

$selQry = "SELECT * FROM tbl_eventmanagement WHERE eventmanagement_id='".$_SESSION['eid']."'";
$row = $Con->query($selQry);
$data = $row->fetch_assoc();

if (isset($_POST['btn_submit'])) {
    $oldpassword = $_POST['txt_oldpassword'];
    $newpassword = $_POST['txt_newpassword'];
    $retypepassword = $_POST['txt_retypepassword'];

    if ($data['eventmanagement_password'] == $oldpassword) {
        if ($newpassword == $retypepassword) {
            $upQry = "UPDATE tbl_eventmanagement SET eventmanagement_password='".$newpassword."' WHERE eventmanagement_id='".$_SESSION['eid']."'";
            if ($Con->query($upQry)) {
                ?>
                <script>
                    alert("Password Changed");
                    window.location="MyProfile.php";
                </script>
                <?php
            } else {
                ?>
                <script>
                    alert("Password Update Failed");
                    window.location="ChangePassword.php";
                </script>
                <?php
            }
        } else {
            ?>
            <script>
                alert("New Password and Retype Password do not match");
                window.location="ChangePassword.php";
            </script>
            <?php
        }
    } else {
        ?>
        <script>
            alert("Old Password is Incorrect");
            window.location="ChangePassword.php";
        </script>
        <?php
    }
}
?>

<div class="container my-5">
    <h1 class="text-center mb-4">Change Password</h1>
    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-6">
            <div class="card">
                <div class="card-body">
                    <form method="post" action="">
                        <div class="mb-3">
                            <label for="txt_oldpassword" class="form-label">Old Password</label>
                            <input type="password" name="txt_oldpassword" id="txt_oldpassword" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="txt_newpassword" class="form-label">New Password</label>
                            <input type="password" name="txt_newpassword" id="txt_newpassword" class="form-control" required pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" title="Must contain at least one number, one uppercase letter, one lowercase letter, and at least 8 or more characters.">
                        </div>
                        <div class="mb-3">
                            <label for="txt_retypepassword" class="form-label">Re-type Password</label>
                            <input type="password" name="txt_retypepassword" id="txt_retypepassword" class="form-control" required pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" title="Must contain at least one number, one uppercase letter, one lowercase letter, and at least 8 or more characters.">
                        </div>
                        <div class="text-center">
                            <input type="submit" name="btn_submit" value="Change Password" class="btn btn-primary me-2">
                            <input type="reset" value="Cancel" class="btn btn-secondary">
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include("Footer.php"); ?>