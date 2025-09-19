<?php
include("../Assets/Connection/Connection.php");
include("Header.php");

$selQry = "SELECT * FROM tbl_eventmanagement WHERE eventmanagement_id='".$_SESSION['eid']."'";
$row = $Con->query($selQry);
$data = $row->fetch_assoc();

if (isset($_POST['btn_submit'])) {
    $name = $_POST['txt_name'];
    $email = $_POST['txt_email'];
    $contact = $_POST['txt_contact'];

    $upQry = "UPDATE tbl_eventmanagement 
              SET eventmanagement_name='$name', 
                  eventmanagement_email='$email', 
                  eventmanagement_contact='$contact' 
              WHERE eventmanagement_id='".$_SESSION['eid']."'";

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
    <h2 class="text-center mb-4">Edit Profile</h2>
    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-6">
            <div class="card">
                <div class="card-body">
                    <form method="post" action="">
                        <div class="mb-3">
                            <label for="txt_name" class="form-label">Name</label>
                            <input type="text" name="txt_name" id="txt_name" class="form-control" value="<?php echo $data['eventmanagement_name']; ?>" required pattern="^[A-Z]+[a-zA-Z ]*$" title="Name allows only alphabets and spaces, and the first letter must be a capital letter.">
                        </div>
                        <div class="mb-3">
                            <label for="txt_email" class="form-label">Email</label>
                            <input type="email" name="txt_email" id="txt_email" class="form-control" value="<?php echo $data['eventmanagement_email']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="txt_contact" class="form-label">Contact</label>
                            <input type="text" name="txt_contact" id="txt_contact" class="form-control" value="<?php echo $data['eventmanagement_contact']; ?>" required pattern="[6-9]{1}[0-9]{9}" title="Phone number must start with 6, 7, 8, or 9 and be followed by 9 digits.">
                        </div>
                        <div class="text-center">
                            <input type="submit" name="btn_submit" value="Update" class="btn btn-primary">
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include("Footer.php"); ?>