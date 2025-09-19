<?php
include("../Assets/Connection/Connection.php");
include("Header.php");

$adminId = "";
$adminName = "";
$adminEmail = "";
$adminPassword = "";

if(isset($_POST['btn_submit'])) {
    $adminName     = $_POST['txt_name'];
    $adminEmail    = $_POST['txt_email'];
    $adminPassword = $_POST['txt_password'];
    $hiddenId      = $_POST['txt_id'];

    if($hiddenId == "") {
        $checkQry = "SELECT * FROM tbl_admin WHERE admin_email='".$adminEmail."'";
        $checkRes = $Con->query($checkQry);
        if($checkRes->num_rows > 0) {
            echo "<script>alert('Email Already Exists'); window.location='AdminRegistration.php';</script>";
        } else {
            $insQry = "INSERT INTO tbl_admin(admin_name, admin_email, admin_password) 
                       VALUES('".$adminName."', '".$adminEmail."', '".$adminPassword."')";
            $Con->query($insQry);
            echo "<script>alert('Admin Inserted Successfully'); window.location='AdminRegistration.php';</script>";
        }
    } else {
        $upQry = "UPDATE tbl_admin SET admin_name='".$adminName."', admin_email='".$adminEmail."', admin_password='".$adminPassword."' 
                  WHERE admin_id='".$hiddenId."'";
        $Con->query($upQry);
        echo "<script>alert('Admin Updated Successfully'); window.location='AdminRegistration.php';</script>";
    }
}

if(isset($_GET['Did'])) {
    $delQry = "DELETE FROM tbl_admin WHERE admin_id='".$_GET['Did']."'";
    $Con->query($delQry);
    echo "<script>alert('Admin Deleted Successfully'); window.location='AdminRegistration.php';</script>";
}

if(isset($_GET['Eid'])) {
    $editSel = "SELECT * FROM tbl_admin WHERE admin_id='".$_GET['Eid']."'";
    $row = $Con->query($editSel);
    $editData = $row->fetch_assoc();
    $adminId = $editData['admin_id'];
    $adminName = $editData['admin_name'];
    $adminEmail = $editData['admin_email'];
    $adminPassword = $editData['admin_password'];
}
?>

<style>
  .form-container, .table-container {
      width: 70%;
      margin: 20px auto;
      padding: 20px;
      border-radius: 8px;
      background: #fff;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
  }
  .form-container h4, .table-container h4 {
      margin-bottom: 20px;
      text-align: center;
  }
  table {
      width: 100%;
      border-collapse: collapse;
      text-align: center;
  }
  table th, table td {
      padding: 10px;
      border: 1px solid #ddd;
  }
  table th {
      background: #f5f5f5;
  }
  .btn {
      padding: 6px 12px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      text-decoration: none;
      color: #fff;
      font-size: 14px;
  }
  .btn-edit {
      background-color: #007bff;
  }
  .btn-delete {
      background-color: #dc3545;
  }
  .btn i {
      margin-right: 5px;
  }
  input[type="text"], input[type="email"], input[type="password"] {
      width: 100%;
      padding: 8px;
      margin-top: 5px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 4px;
  }
  input[type="submit"] {
      background: #28a745;
      color: #fff;
      border: none;
      padding: 10px 20px;
      border-radius: 5px;
      cursor: pointer;
  }
  input[type="submit"]:hover {
      background: #218838;
  }
</style>

<div class="form-container">
  <h4><?php echo ($adminId != "") ? "Edit Admin" : "Add Admin"; ?></h4>
  <form method="post">
    <input type="hidden" name="txt_id" value="<?php echo $adminId; ?>">
    <label>Admin Name</label>
    <input type="text" name="txt_name" value="<?php echo $adminName; ?>" required>
    
    <label>Admin Email</label>
    <input type="email" name="txt_email" value="<?php echo $adminEmail; ?>" required>
    
    <label>Admin Password</label>
    <input type="password" name="txt_password" value="<?php echo $adminPassword; ?>" required>
    
    <div style="text-align:center;">
      <input type="submit" name="btn_submit" value="<?php echo ($adminId != "") ? "Update" : "Submit"; ?>">
    </div>
  </form>
</div>

<div class="table-container">
  <h4>Admin List</h4>
  <table>
    <tr>
        <th>SI No</th>
        <th>Admin Name</th>
        <th>Admin Email</th>
        <th>Password</th>
        <th>Action</th>
    </tr>
    <?php
    $i = 0;
    $selQry = "SELECT * FROM tbl_admin";
    $row = $Con->query($selQry);
    while($data = $row->fetch_assoc()) {
        $i++;
    ?>
    <tr>
        <td><?php echo $i; ?></td>
        <td><?php echo $data['admin_name']; ?></td>
        <td><?php echo $data['admin_email']; ?></td>
        <td><?php echo $data['admin_password']; ?></td>
        <td>
            <a href="AdminRegistration.php?Eid=<?php echo $data['admin_id']; ?>" class="btn btn-edit"><i class="fa fa-edit"></i>Edit</a>
            <a href="AdminRegistration.php?Did=<?php echo $data['admin_id']; ?>" class="btn btn-delete" onclick="return confirm('Are you sure?');"><i class="fa fa-trash"></i>Delete</a>
        </td>
    </tr>
    <?php } ?>
  </table>
</div>

<?php include("Footer.php"); ?>
