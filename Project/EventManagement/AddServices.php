<?php
include("../Assets/Connection/Connection.php");
include("Header.php");

$edit_service = null;
if (isset($_GET['eid'])) {
    $selEditQry = "SELECT * FROM tbl_managementservice WHERE managementservice_id='".$_GET['eid']."'";
    $editResult = $Con->query($selEditQry);
    $edit_service = $editResult->fetch_assoc();
}

if (isset($_POST['btn_submit'])) {
    $servicetype_id = $_POST['sel_servicetype'];
    $details = $_POST['txt_details'];
    $rate = $_POST['txt_rate'];
    $eventmanagement_id = $_SESSION['eid'];
    $managementservice_id = $_POST['hdn_managementservice_id'];

    if ($managementservice_id == "") {
        $checkQry = "SELECT * FROM tbl_managementservice WHERE servicetype_id='$servicetype_id' AND eventmanagement_id='$eventmanagement_id'";
        $result = $Con->query($checkQry);
        if ($result->num_rows > 0) {
            echo "<script>alert('Service Type Already Exists!'); window.location='AddServices.php';</script>";
            exit();
        }
        $insQry = "INSERT INTO tbl_managementservice(servicetype_id, managementservice_details, managementservice_rate, eventmanagement_id)
                   VALUES ('$servicetype_id', '$details', '$rate', '$eventmanagement_id')";
        if ($Con->query($insQry)) {
            echo "<script>alert('Data Inserted'); window.location='AddServices.php';</script>";
            exit();
        } else {
            echo "<script>alert('Insertion Failed'); window.location='AddServices.php';</script>";
            exit();
        }
    } else {
        $updQry = "UPDATE tbl_managementservice SET servicetype_id='$servicetype_id', managementservice_details='$details', managementservice_rate='$rate'
                   WHERE managementservice_id='$managementservice_id'";
        if ($Con->query($updQry)) {
            echo "<script>alert('Data Updated'); window.location='AddServices.php';</script>";
            exit();
        } else {
            echo "<script>alert('Update Failed'); window.location='AddServices.php';</script>";
            exit();
        }
    }
}

if (isset($_GET['did'])) {
    $delQry = "DELETE FROM tbl_managementservice WHERE managementservice_id='".$_GET['did']."'";
    if ($Con->query($delQry)) {
        echo "<script>alert('Deleted'); window.location='AddServices.php';</script>";
        exit();
    }
}
?>

<div class="container my-5">
    <h1 class="text-center mb-4">Add Services</h1>

    <div class="card shadow-sm mb-5">
        <div class="card-body">
            <form method="post" action="">
                <input type="hidden" name="hdn_managementservice_id" value="<?php echo isset($edit_service) ? $edit_service['managementservice_id'] : ''; ?>" />
                <div class="row g-3">
                    <div class="col-12">
                        <label for="sel_servicetype" class="form-label">Service Type</label>
                        <select name="sel_servicetype" id="sel_servicetype" class="form-select" required>
                            <option value="">Select Service Type</option>
                            <?php
                            $selQry = "SELECT * FROM tbl_servicetype";
                            $result = $Con->query($selQry);
                            while ($row = $result->fetch_assoc()) {
                                $selected = (isset($edit_service) && $edit_service['servicetype_id'] == $row['servicetype_id']) ? 'selected' : '';
                            ?>
                            <option value="<?php echo $row['servicetype_id']; ?>" <?php echo $selected; ?>><?php echo $row['servicetype_name']; ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="col-12">
                        <label for="txt_details" class="form-label">Details</label>
                        <textarea name="txt_details" id="txt_details" class="form-control" required rows="5" cols="45"><?php echo isset($edit_service) ? $edit_service['managementservice_details'] : ''; ?></textarea>
                    </div>
                    <div class="col-12">
                        <label for="txt_rate" class="form-label">Rate</label>
                        <input type="number" name="txt_rate" id="txt_rate" class="form-control" value="<?php echo isset($edit_service) ? $edit_service['managementservice_rate'] : ''; ?>" required step="0.01" min="0">
                    </div>
                    <div class="col-12 text-center">
                        <input type="submit" name="btn_submit" value="<?php echo isset($edit_service) ? 'Update' : 'Submit'; ?>" class="btn btn-primary">
                    </div>
                </div>
            </form>
        </div>
    </div>

    <h2 class="text-center mb-4">Existing Services</h2>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Sl No</th>
                            <th>Service Type</th>
                            <th>Details</th>
                            <th>Rate</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $i = 0;
                        $selQry = "SELECT ms.*, st.servicetype_name FROM tbl_managementservice ms 
                                   LEFT JOIN tbl_servicetype st ON ms.servicetype_id = st.servicetype_id 
                                   WHERE ms.eventmanagement_id='".$_SESSION['eid']."'";
                        $row = $Con->query($selQry);
                        if ($row && $row->num_rows > 0) {
                            while ($data = $row->fetch_assoc()) {
                                $i++;
                        ?>
                        <tr>
                            <td><?php echo $i; ?></td>
                            <td><?php echo $data['servicetype_name']; ?></td>
                            <td><?php echo $data['managementservice_details']; ?></td>
                            <td><?php echo $data['managementservice_rate']; ?></td>
                            <td>
                                <a href="AddServices.php?did=<?php echo $data['managementservice_id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</a>
                                <a href="AddServices.php?eid=<?php echo $data['managementservice_id']; ?>" class="btn btn-primary btn-sm ms-2">Edit</a>
                            </td>
                        </tr>
                        <?php
                            }
                        } else {
                        ?>
                        <tr>
                            <td colspan="5" class="text-center">No Services Found</td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php
include("Footer.php");
?>