<?php
include("../Assets/Connection/Connection.php");
include("Header.php");

$districtId = "";
$districtName = "";

if(isset($_POST['btn_submit'])) {
    $districtName = $_POST['txt_districtname'];
    $hiddenId     = $_POST['txt_id'];

    if($hiddenId == "") {
        $checkQry = "SELECT * FROM tbl_district WHERE district_name='".$districtName."'";
        $checkRes = $Con->query($checkQry);
        if($checkRes->num_rows > 0) {
            echo "<script>alert('District Already Exists'); window.location='District.php';</script>";
        } else {
            $insQry = "INSERT INTO tbl_district(district_name) VALUES('".$districtName."')";
            $Con->query($insQry);
            echo "<script>alert('District Inserted Successfully'); window.location='District.php';</script>";
        }
    } else {
        $upQry = "UPDATE tbl_district SET district_name='".$districtName."' WHERE district_id='".$hiddenId."'";
        $Con->query($upQry);
        echo "<script>alert('District Updated Successfully'); window.location='District.php';</script>";
    }
}

if(isset($_GET['Did'])) {
    $delQry = "DELETE FROM tbl_district WHERE district_id='".$_GET['Did']."'";
    $Con->query($delQry);
    echo "<script>alert('District Deleted Successfully'); window.location='District.php';</script>";
}

if(isset($_GET['Eid'])) {
    $editSel = "SELECT * FROM tbl_district WHERE district_id='".$_GET['Eid']."'";
    $row = $Con->query($editSel);
    $editData = $row->fetch_assoc();
    $districtId = $editData['district_id'];
    $districtName = $editData['district_name'];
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
  input[type="text"] {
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
  <h4><?php echo ($districtId != "") ? "Edit District" : "Add District"; ?></h4>
  <form method="post">
    <input type="hidden" name="txt_id" value="<?php echo $districtId; ?>">
    <label>District Name</label>
    <input type="text" name="txt_districtname" value="<?php echo $districtName; ?>" required>
    <div style="text-align:center;">
      <input type="submit" name="btn_submit" value="<?php echo ($districtId != "") ? "Update" : "Submit"; ?>">
    </div>
  </form>
</div>

<div class="table-container">
  <h4>District List</h4>
  <table>
    <tr>
        <th>SI No</th>
        <th>District Name</th>
        <th>Action</th>
    </tr>
    <?php
    $i = 0;
    $selQry = "SELECT * FROM tbl_district";
    $row = $Con->query($selQry);
    while($data = $row->fetch_assoc()) {
        $i++;
    ?>
    <tr>
        <td><?php echo $i; ?></td>
        <td><?php echo $data['district_name']; ?></td>
        <td>
            <a href="District.php?Eid=<?php echo $data['district_id']; ?>" class="btn btn-edit"><i class="fa fa-edit"></i>Edit</a>
            <a href="District.php?Did=<?php echo $data['district_id']; ?>" class="btn btn-delete" onclick="return confirm('Are you sure?');"><i class="fa fa-trash"></i>Delete</a>
        </td>
    </tr>
    <?php } ?>
  </table>
</div>

<?php include("Footer.php"); ?>
