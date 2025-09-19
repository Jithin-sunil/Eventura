<?php
include("../Assets/Connection/Connection.php");
session_start();

if (isset($_POST['btn_submit'])) {
    $email    = $_POST['txt_email'];
    $password = $_POST['txt_password'];

    $selAdmin = "SELECT * FROM tbl_admin WHERE admin_email='" . $email . "' AND admin_password='" . $password . "'";
    $resAdmin = $Con->query($selAdmin);

    $selUser = "SELECT * FROM tbl_user WHERE user_email='" . $email . "' AND user_password='" . $password . "'";
    $resUser = $Con->query($selUser);

    $selEvent = "SELECT * FROM tbl_eventmanagement WHERE eventmanagement_email='" . $email . "' AND eventmanagement_password='" . $password . "'";
    $resEvent = $Con->query($selEvent);

    if ($dataAdmin = $resAdmin->fetch_assoc()) {
        $_SESSION['aid']   = $dataAdmin['admin_id'];
        $_SESSION['aname'] = $dataAdmin['admin_name'];
        header("location:../Admin/HomePage.php");
        
    } elseif ($dataUser = $resUser->fetch_assoc()) {
        $_SESSION['uid']   = $dataUser['user_id'];
        $_SESSION['uname'] = $dataUser['user_name'];
        header("location:../User/HomePage.php");
        
    } elseif ($dataEvent = $resEvent->fetch_assoc()) {
        if ($dataEvent['eventmanagement_status'] == 1) {
            $_SESSION['eid']   = $dataEvent['eventmanagement_id'];
            $_SESSION['ename'] = $dataEvent['eventmanagement_name'];
            header("location:../EventManagement/HomePage.php");
            
        } elseif ($dataEvent['eventmanagement_status'] == 2) {
            echo "<script>alert('Your Event Management account has been rejected.'); window.location='Login.php';</script>";
        } else {
            echo "<script>alert('Your Event Management account is pending verification.'); window.location='Login.php';</script>";
        }
    } else {
        echo "<script>alert('Invalid login credentials. Please try again.'); window.location='Login.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login | Event Platform</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<!-- Lottie -->
<script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>

<style>
body {
    background: linear-gradient(135deg, #667eea, #764ba2);
    height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
}
.login-card {
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0px 10px 30px rgba(0,0,0,0.2);
}
.login-left {
    background: #fff;
    padding: 40px;
}
.login-right {
    background: #f8f9fa;
    display: flex;
    align-items: center;
    justify-content: center;
}
h2 {
    font-weight: 700;
    color: #764ba2;
    margin-bottom: 20px;
}
.btn-login {
    background: #764ba2;
    color: #fff;
    border-radius: 25px;
    transition: 0.3s;
}
.btn-login:hover {
    background: #667eea;
}
.password-wrapper {
    position: relative;
}
.password-wrapper i {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    cursor: pointer;
    color: #666;
}
</style>
</head>
<body>

<div class="container">
  <div class="row justify-content-center">
    <div class="col-lg-8">
      <div class="row login-card">

        <!-- Left Side Form -->
        <div class="col-md-6 login-left">
          <h2><i class="fa fa-lock"></i> Login</h2>
          <form method="post">

            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" name="txt_email" class="form-control" required>
            </div>

            <div class="mb-3 password-wrapper">
              <label class="form-label">Password</label>
              <input type="password" name="txt_password" id="txt_password" class="form-control" required>
              <i class="fa fa-eye" id="togglePassword"></i>
            </div>

            <div class="d-grid">
              <button type="submit" name="btn_submit" class="btn btn-login btn-lg">Login</button>
            </div>

          </form>
        </div>

        <!-- Right Side Animation -->
        <div class="col-md-6 login-right">
          <lottie-player 
            src="https://assets1.lottiefiles.com/packages/lf20_jcikwtux.json"  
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

<script>
// Show/Hide Password
document.getElementById("togglePassword").addEventListener("click", function() {
  let pwd = document.getElementById("txt_password");
  if (pwd.type === "password") {
    pwd.type = "text";
    this.classList.remove("fa-eye");
    this.classList.add("fa-eye-slash");
  } else {
    pwd.type = "password";
    this.classList.remove("fa-eye-slash");
    this.classList.add("fa-eye");
  }
});
</script>

</body>
</html>
