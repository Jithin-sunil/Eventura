<?php
include("../Assets/Connection/Connection.php");

if(isset($_POST['btn_submit']))
{
    $name     = $_POST['txt_name'];
    $email    = $_POST['txt_email'];
    $contact  = $_POST['txt_contact'];
    $address  = $_POST['txt_address'];
    $password = $_POST['txt_password'];
    $place    = $_POST['sel_place'];

    $photo    = $_FILES['file_photo']['name'];
    $path     = $_FILES['file_photo']['tmp_name'];
    move_uploaded_file($path,"../Assets/Files/User/Photo/".$photo);

    $insQry="INSERT INTO tbl_user(user_name,user_email,user_contact,user_address,user_photo,user_password,place_id) 
             VALUES('$name','$email','$contact','$address','$photo','$password','$place')";

    if($Con->query($insQry)) {
        echo "<script>alert('User Registered Successfully'); window.location='UserRegistration.php';</script>";
    } else {
        echo "<script>alert('Error While Registering User'); window.location='UserRegistration.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>User Registration</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<!-- Lottie -->
<script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>

<style>
body {
    background: linear-gradient(135deg, #667eea, #764ba2);

    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}
.card-reg {
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0px 10px 30px rgba(0,0,0,0.2);
}
.card-left {
    background: #fff;
    padding: 30px;
}
.card-right {
    background: #f8f9fa;
    display: flex;
    align-items: center;
    justify-content: center;
}
h2 {
    font-weight: 700;
    color: #ff4b2b;
    margin-bottom: 20px;
}
.btn-register {
    background: #ff4b2b;
    color: #fff;
    border-radius: 25px;
    transition: 0.3s;
}
.btn-register:hover {
    background: #ff6a4d;
}
</style>
</head>
<body>

<div class="container">
  <div class="row justify-content-center">
    <div class="col-lg-10">
      <div class="row card-reg">

        <!-- Left Side Form -->
        <div class="col-md-7 card-left">
          <h2><i class="fa fa-user-plus"></i> User Registration</h2>
          <form method="post" enctype="multipart/form-data">

            <div class="row mb-3">
              <div class="col-md-6">
                <label class="form-label">Name</label>
                <input type="text" name="txt_name" class="form-control" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Email</label>
                <input type="email" name="txt_email" class="form-control" required>
              </div>
            </div>

            <div class="row mb-3">
              <div class="col-md-6">
                <label class="form-label">Contact</label>
                <input type="text" name="txt_contact" class="form-control" required pattern="[7-9]{1}[0-9]{9}">
              </div>
              <div class="col-md-6">
                <label class="form-label">Password</label>
                <input type="password" name="txt_password" class="form-control" required>
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label">Address</label>
              <textarea name="txt_address" class="form-control" rows="3" required></textarea>
            </div>

            <div class="row mb-3">
              <div class="col-md-6">
                <label class="form-label">District</label>
                <select name="sel_district" id="sel_district" class="form-select" onchange="getPlace(this.value)" required>
                  <option value="">-- Select District --</option>
                  <?php
                  $selQry="SELECT * FROM tbl_district";
                  $row=$Con->query($selQry);
                  while($data=$row->fetch_assoc()) {
                      echo "<option value='".$data['district_id']."'>".$data['district_name']."</option>";
                  }
                  ?>
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label">Place</label>
                <select name="sel_place" id="sel_place" class="form-select" required>
                  <option value="">-- Select Place --</option>
                </select>
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label">Upload Photo</label>
              <input type="file" name="file_photo" class="form-control" required>
            </div>

            <div class="d-grid">
              <button type="submit" name="btn_submit" class="btn btn-register btn-lg">Sign Up</button>
            </div>

          </form>
        </div>

        <!-- Right Side Animation -->
        <div class="col-md-5 card-right">
          <lottie-player 
            src="https://assets9.lottiefiles.com/packages/lf20_w51pcehl.json"  
            background="transparent"  
            speed="1"  
            style="width: 100%; height: 100%;"  
            loop autoplay>
          </lottie-player>
        </div>

      </div>
    </div>
  </div>
</div>

<script src="../Assets/JQ/jQuery.js"></script> 
<script>
function getPlace(did) {
    $.ajax({
        url:"../Assets/AjaxPages/AjaxPlace.php?did="+did,
        success: function(result){
            $("#sel_place").html(result);
        }
    });
}
</script>

</body>
</html>
