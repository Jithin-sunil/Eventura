<?php
include("../Assets/Connection/Connection.php");
include("Header.php");

$selQry = "SELECT * FROM tbl_user WHERE user_id='" . $_SESSION['uid'] . "'";
$row = $Con->query($selQry);
$data = $row->fetch_assoc();

if (isset($_POST['btn_submit'])) {
    $oldpassword    = $_POST['txt_oldpassword'];
    $newpassword    = $_POST['txt_newpassword'];
    $retypepassword = $_POST['txt_retypepassword'];

    if ($data['user_password'] == $oldpassword) {
        if ($newpassword == $retypepassword) {
            $upQry = "UPDATE tbl_user SET user_password='" . $newpassword . "' WHERE user_id='" . $_SESSION['uid'] . "'";
            if ($Con->query($upQry)) {
                ?>
                <script>
                alert("Password Changed Successfully");
                window.location="MyProfile.php";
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
        alert("Wrong Old Password");
        window.location="ChangePassword.php";
        </script>
        <?php
    }
}
?>

<div class="container my-5">
    <h1 class="text-center mb-4">Change Password</h1>

    <div class="card shadow-sm">
        <div class="card-body">
            <form id="form1" name="form1" method="post" action="">
                <div class="row g-3">
                    <div class="col-12">
                        <label for="txt_oldpassword" class="form-label">Old Password</label>
                        <input type="password" name="txt_oldpassword" id="txt_oldpassword" class="form-control" required>
                    </div>
                    <div class="col-12">
                        <label for="txt_newpassword" class="form-label">New Password</label>
                        <input type="password" name="txt_newpassword" id="txt_newpassword" class="form-control" required>
                    </div>
                    <div class="col-12">
                        <label for="txt_retypepassword" class="form-label">Re-Type Password</label>
                        <input type="password" name="txt_retypepassword" id="txt_retypepassword" class="form-control" required>
                    </div>
                    <div class="col-12 text-center">
                        <input type="submit" name="btn_submit" id="btn_submit" value="Change Password" class="btn btn-primary">
                        <input type="reset" name="btn_reset" id="btn_reset" value="Cancel" class="btn btn-secondary ms-2">
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
include("Footer.php");
?>