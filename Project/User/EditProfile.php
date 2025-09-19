<?php
include("../Assets/Connection/Connection.php");
include("Header.php");

$selQry = "SELECT * FROM tbl_user WHERE user_id='" . $_SESSION['uid'] . "'";
$row = $Con->query($selQry);
$data = $row->fetch_assoc();

if (isset($_POST['btn_submit'])) {
    $name    = $_POST['txt_name'];
    $email   = $_POST['txt_email'];
    $contact = $_POST['txt_contact'];
    $address = $_POST['txt_address'];

    $upQry = "UPDATE tbl_user 
              SET user_name='" . $name . "', 
                  user_email='" . $email . "', 
                  user_contact='" . $contact . "', 
                  user_address='" . $address . "' 
              WHERE user_id='" . $_SESSION['uid'] . "'";

    if ($Con->query($upQry)) {
        ?>
        <script>
        alert("Profile Updated Successfully");
        window.location="MyProfile.php";
        </script>
        <?php
    }
}
?>

<div class="container my-5">
    <h1 class="text-center mb-4">Edit Profile</h1>

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="post">
                <div class="row g-3">
                    <div class="col-12">
                        <label for="txt_name" class="form-label">Name</label>
                        <input type="text" name="txt_name" id="txt_name" class="form-control" value="<?php echo $data['user_name']; ?>" required pattern="^[A-Z]+[a-zA-Z ]*$" title="Name allows only alphabets and spaces, and the first letter must be a capital letter.">
                    </div>
                    <div class="col-12">
                        <label for="txt_email" class="form-label">Email</label>
                        <input type="email" name="txt_email" id="txt_email" class="form-control" value="<?php echo $data['user_email']; ?>" required>
                    </div>
                    <div class="col-12">
                        <label for="txt_contact" class="form-label">Contact</label>
                        <input type="text" name="txt_contact" id="txt_contact" class="form-control" value="<?php echo $data['user_contact']; ?>" required pattern="[6-9]{1}[0-9]{9}" title="Phone number must start with 6, 7, 8, or 9 and be followed by 9 digits.">
                    </div>
                    <div class="col-12">
                        <label for="txt_address" class="form-label">Address</label>
                        <textarea name="txt_address" id="txt_address" class="form-control" required rows="4"><?php echo $data['user_address']; ?></textarea>
                    </div>
                    <div class="col-12 text-center">
                        <input type="submit" name="btn_submit" value="Update" class="btn btn-primary">
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
include("Footer.php");
?>