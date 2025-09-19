<?php
include("../Assets/Connection/Connection.php");
include("Header.php");

$servicetypeId = "";
$servicetypeName = "";

if (isset($_POST['btn_submit'])) {
    $servicetypeName = $_POST['txt_servicetype'];
    $hiddenId = $_POST['txt_id'];

    if ($hiddenId == "") {
        $checkQry = "select * from tbl_servicetype where servicetype_name='".$servicetypeName."'";
        $checkRes = $Con->query($checkQry);
        if ($checkRes->num_rows > 0) {
            echo "<script>alert('Service Type Already Exists'); window.location='ServiceType.php';</script>";
        } else {
            $insQry = "insert into tbl_servicetype(servicetype_name) values('".$servicetypeName."')";
            if ($Con->query($insQry)) {
                echo "<script>alert('Service Type Inserted Successfully'); window.location='ServiceType.php';</script>";
            } else {
                echo "<script>alert('Error Inserting Service Type'); window.location='ServiceType.php';</script>";
            }
        }
    } else {
        $upQry = "update tbl_servicetype set servicetype_name='".$servicetypeName."' where servicetype_id='".$hiddenId."'";
        if ($Con->query($upQry)) {
            echo "<script>alert('Service Type Updated Successfully'); window.location='ServiceType.php';</script>";
        } else {
            echo "<script>alert('Error Updating Service Type'); window.location='ServiceType.php';</script>";
        }
    }
}

if (isset($_GET['Did'])) {
    $delQry = "delete from tbl_servicetype where servicetype_id='".$_GET['Did']."'";
    if ($Con->query($delQry)) {
        echo "<script>alert('Service Type Deleted Successfully'); window.location='ServiceType.php';</script>";
    } else {
        echo "<script>alert('Error Deleting Service Type'); window.location='ServiceType.php';</script>";
    }
}

if (isset($_GET['Eid'])) {
    $editSel = "select * from tbl_servicetype where servicetype_id='".$_GET['Eid']."'";
    $row = $Con->query($editSel);
    $editData = $row->fetch_assoc();
    $servicetypeId = $editData['servicetype_id'];
    $servicetypeName = $editData['servicetype_name'];
}
?>

<div class="container mt-4">
    <h2 class="text-center mb-4">Service Type</h2>
    <form method="post">
        <table class="table table-bordered w-50 mx-auto">
            <tr>
                <td>Service Type Name</td>
                <td>
                    <input type="hidden" name="txt_id" value="<?php echo $servicetypeId ?>" />
                    <input type="text" name="txt_servicetype" class="form-control" value="<?php echo $servicetypeName ?>" required />
                </td>
            </tr>
            <tr>
                <td colspan="2" class="text-center">
                    <input type="submit" name="btn_submit" class="btn btn-success" value="Submit" />
                </td>
            </tr>
        </table>
    </form>

    <h3 class="text-center mt-5">Service Type List</h3>
    <table class="table table-bordered w-75 mx-auto mt-3">
        <thead>
            <tr>
                <th>SI No</th>
                <th>Service Type Name</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $i = 0;
            $selQry = "select * from tbl_servicetype";
            $row = $Con->query($selQry);
            while ($data = $row->fetch_assoc()) {
                $i++;
                ?>
                <tr>
                    <td><?php echo $i ?></td>
                    <td><?php echo $data['servicetype_name'] ?></td>
                    <td>
                        <a href="ServiceType.php?Eid=<?php echo $data['servicetype_id'] ?>" class="btn btn-primary btn-sm">Edit</a>
                        <a href="ServiceType.php?Did=<?php echo $data['servicetype_id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this?')">Delete</a>
                    </td>
                </tr>
                <?php
            }
            ?>
        </tbody>
    </table>
</div>

<?php include("Footer.php"); ?>
