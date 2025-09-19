<?php
include("../Assets/Connection/Connection.php");
include("Header.php");

$eventId = "";
$eventName = "";

if(isset($_POST['btn_submit'])) {
    $eventName = $_POST['txt_eventname'];
    $hiddenId  = $_POST['txt_id'];

    if($hiddenId == "") {
        $checkQry = "SELECT * FROM tbl_event WHERE event_name='".$eventName."'";
        $checkRes = $Con->query($checkQry);
        if($checkRes->num_rows > 0) {
            echo "<script>alert('Event Already Exists'); window.location='Event.php';</script>";
        } else {
            $insQry = "INSERT INTO tbl_event(event_name) VALUES('".$eventName."')";
            $Con->query($insQry);
            echo "<script>alert('Event Inserted Successfully'); window.location='Event.php';</script>";
        }
    } else {
        $upQry = "UPDATE tbl_event SET event_name='".$eventName."' WHERE event_id='".$hiddenId."'";
        $Con->query($upQry);
        echo "<script>alert('Event Updated Successfully'); window.location='Event.php';</script>";
    }
}

if(isset($_GET['Did'])) {
    $delQry = "DELETE FROM tbl_event WHERE event_id='".$_GET['Did']."'";
    $Con->query($delQry);
    echo "<script>alert('Event Deleted Successfully'); window.location='Event.php';</script>";
}

if(isset($_GET['Eid'])) {
    $editSel = "SELECT * FROM tbl_event WHERE event_id='".$_GET['Eid']."'";
    $row = $Con->query($editSel);
    $editData = $row->fetch_assoc();
    $eventId = $editData['event_id'];
    $eventName = $editData['event_name'];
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
  <h4><?php echo ($eventId != "") ? "Edit Event" : "Add Event"; ?></h4>
  <form method="post">
    <input type="hidden" name="txt_id" value="<?php echo $eventId; ?>">
    <label>Event Name</label>
    <input type="text" name="txt_eventname" value="<?php echo $eventName; ?>" required>
    <div style="text-align:center;">
      <input type="submit" name="btn_submit" value="<?php echo ($eventId != "") ? "Update" : "Submit"; ?>">
    </div>
  </form>
</div>

<div class="table-container">
  <h4>Event List</h4>
  <table>
    <tr>
        <th>SI No</th>
        <th>Event Name</th>
        <th>Action</th>
    </tr>
    <?php
    $i = 0;
    $selQry = "SELECT * FROM tbl_event";
    $row = $Con->query($selQry);
    while($data = $row->fetch_assoc()) {
        $i++;
    ?>
    <tr>
        <td><?php echo $i; ?></td>
        <td><?php echo $data['event_name']; ?></td>
        <td>
            <a href="Event.php?Eid=<?php echo $data['event_id']; ?>" class="btn btn-edit"><i class="fa fa-edit"></i>Edit</a>
            <a href="Event.php?Did=<?php echo $data['event_id']; ?>" class="btn btn-delete" onclick="return confirm('Are you sure?');"><i class="fa fa-trash"></i>Delete</a>
        </td>
    </tr>
    <?php } ?>
  </table>
</div>

<?php include("Footer.php"); ?>
