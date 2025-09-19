<?php
include("../Assets/Connection/Connection.php");
include("Header.php");

$typeId = "";
$typeName = "";

if(isset($_POST['btn_submit']))
{
	$typeName = $_POST['txt_managementtype'];
	$hiddenId = $_POST['txt_id'];

	if($hiddenId=="")
	{
		$checkQry="select * from tbl_managementtype where managementtype_name='".$typeName."'";
		$checkRes=$Con->query($checkQry);
		if($checkRes->num_rows>0)
		{
			?>
			<script>
			alert("Event Management Type Already Exists");
			window.location="ManagementType.php";
			</script>
			<?php
		}
		else
		{
			$insQry = "insert into tbl_managementtype(managementtype_name) values('".$typeName."')";
			if($Con->query($insQry))
			{
				?>
				<script>
				alert("Event Management Type Inserted Successfully");
				window.location="ManagementType.php";
				</script>
				<?php
			}
			else
			{
				?>
				<script>
				alert("Error Inserting Event Management Type");
				window.location="ManagementType.php";
				</script>
				<?php
			}
		}
	}
	else
	{
		$upQry="update tbl_managementtype set managementtype_name='".$typeName."' where managementtype_id='".$hiddenId."'";
		if($Con->query($upQry))
		{
			?>
			<script>
			alert("Event Management Type Updated Successfully");
			window.location="ManagementType.php";
			</script>
			<?php
		}
		else
		{
			?>
			<script>
			alert("Error Updating Event Management Type");
			window.location="ManagementType.php";
			</script>
			<?php
		}
	}
}

if(isset($_GET['Did']))
{
	$delQry="delete from tbl_managementtype where managementtype_id='".$_GET['Did']."'";
	if($Con->query($delQry))
	{
		?>
		<script>
		alert("Event Management Type Deleted Successfully");
		window.location="ManagementType.php";
		</script>
		<?php
	}
	else
	{
		?>
		<script>
		alert("Error Deleting Event Management Type");
		window.location="ManagementType.php";
		</script>
		<?php
	}
}

if(isset($_GET['Eid']))
{
	$editSel="select * from tbl_managementtype where managementtype_id='".$_GET['Eid']."'";
	$row=$Con->query($editSel);
	$editData=$row->fetch_assoc();
	$typeId   = $editData['managementtype_id'];
	$typeName = $editData['managementtype_name'];
}
?>

<style>
.table-container {
    width: 70%;
    margin: 20px auto;
    padding: 20px;
    border-radius: 8px;
    background: #fff;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}
.table-container h1 {
    text-align: center;
    margin-bottom: 20px;
}
table {
    width: 100%;
    border-collapse: collapse;
    text-align: center;
}
table th, table td {
    padding: 8px;
    border: 1px solid #ddd;
}
table th {
    background: #f5f5f5;
}
input[type="text"] {
    width: 90%;
    padding: 5px;
    border-radius: 4px;
    border: 1px solid #ccc;
}
input[type="submit"] {
    padding: 6px 12px;
    border-radius: 5px;
    background-color: #28a745;
    color: #fff;
    border: none;
    cursor: pointer;
}
input[type="submit"]:hover {
    background-color: #218838;
}

</style>

<div class="table-container">
<h1>Event Management Type</h1>
<form id="form1" name="form1" method="post" action="">
  <table>
    <tr>
      <td>Event Management Type</td>
      <td>
      <input type="hidden" name="txt_id" id="txt_id" value="<?php echo $typeId ?>"/>      
      <input type="text" name="txt_managementtype" id="txt_managementtype" value="<?php echo $typeName ?>"/>
      </td>
    </tr>
    <tr>
      <td colspan="2" align="center">
      <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
      </td>
    </tr>
  </table>
</form>
</div>

<div class="table-container">
<table>
    <tr>
      <th>SI No</th>
      <th>Event Management Type</th>
      <th>Action</th>
    </tr>
    <?php
	$i=0;
	$selQry="select * from tbl_managementtype";
	$row=$Con->query($selQry);
	while($data=$row->fetch_assoc())
	{
		$i++;
	?>
    <tr>
      <td><?php echo $i ?></td>
      <td><?php echo $data['managementtype_name'] ?></td>
      <td>
      <a href="ManagementType.php?Eid=<?php echo $data['managementtype_id']?>">Edit</a> |
      <a href="ManagementType.php?Did=<?php echo $data['managementtype_id']?>">Delete</a>
      </td>
    </tr>
    <?php
	}
	?>
</table>
</div>

<?php include("Footer.php"); ?>
