<?php
include("../Assets/Connection/Connection.php");
include("Header.php");

$placeId = "";
$placeName = "";
$districtId = "";

if(isset($_POST['btn_submit']))
{
	$districtId = $_POST['sel_district'];
	$placeName  = $_POST['txt_place'];
	$hiddenId   = $_POST['txt_id'];

	if($hiddenId=="")
	{
		$checkQry="select * from tbl_place where place_name='".$placeName."' and district_id='".$districtId."'";
		$checkRes=$Con->query($checkQry);
		if($checkRes->num_rows>0)
		{
			?>
			<script>
			alert("Place Already Exists in this District");
			window.location="Place.php";
			</script>
			<?php
		}
		else
		{
			$insQry="insert into tbl_place(place_name,district_id) values('".$placeName."','".$districtId."')";
			if($Con->query($insQry))
			{
				?>
				<script>
				alert("Place Inserted Successfully");
				window.location="Place.php";
				</script>
				<?php
			}
			else
			{
				?>
				<script>
				alert("Error Inserting Place");
				window.location="Place.php";
				</script>
				<?php
			}
		}
	}
	else
	{
		$upQry="update tbl_place set place_name='".$placeName."', district_id='".$districtId."' where place_id='".$hiddenId."'";
		if($Con->query($upQry))
		{
			?>
			<script>
			alert("Place Updated Successfully");
			window.location="Place.php";
			</script>
			<?php
		}
		else
		{
			?>
			<script>
			alert("Error Updating Place");
			window.location="Place.php";
			</script>
			<?php
		}
	}
}

if(isset($_GET['Did']))
{
	$delQry="delete from tbl_place where place_id='".$_GET['Did']."'";
	if($Con->query($delQry))
	{
		?>
		<script>
		alert("Place Deleted Successfully");
		window.location="Place.php";
		</script>
		<?php
	}
	else
	{
		?>
		<script>
		alert("Error Deleting Place");
		window.location="Place.php";
		</script>
		<?php
	}
}

if(isset($_GET['Eid']))
{
	$editSel="select * from tbl_place where place_id='".$_GET['Eid']."'";
	$row=$Con->query($editSel);
	$editData=$row->fetch_assoc();
	$placeId   = $editData['place_id'];
	$placeName = $editData['place_name'];
	$districtId= $editData['district_id'];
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
input[type="text"], select {
    width: 90%;
    padding: 5px;
    border-radius: 4px;
    border: 1px solid #ccc;
}
input[type="submit"], input[type="reset"] {
    padding: 6px 12px;
    border-radius: 5px;
    background-color: #28a745;
    color: #fff;
    border: none;
    cursor: pointer;
    margin: 0 5px;
}
input[type="submit"]:hover, input[type="reset"]:hover {
    background-color: #218838;
}
a {
    text-decoration: none;
    color: #007bff;
}
a:hover {
    text-decoration: underline;
}
</style>

<div class="table-container">
<h1>Place</h1>
<form method="post" action="">
  <table>
    <tr>
      <td>District</td>
      <td>
        <select name="sel_district" id="sel_district">
        <option value="">-- Select District --</option>
        <?php
		$selQry="select * from tbl_district";
		$row=$Con->query($selQry);
		while($data=$row->fetch_assoc())
		{
		?>
        <option value="<?php echo $data['district_id']?>"
        <?php if($data['district_id']==$districtId){ echo "selected"; } ?> >
        <?php echo $data['district_name']?>
        </option>
        <?php
		}
		?>
        </select>
      </td>
    </tr>
    <tr>
      <td>Place Name</td>
      <td>
      <input type="hidden" name="txt_id" id="txt_id" value="<?php echo $placeId ?>"/>
      <input type="text" name="txt_place" id="txt_place" value="<?php echo $placeName ?>"/>
      </td>
    </tr>
    <tr>
      <td colspan="2" align="center">
      <input type="submit" name="btn_submit" value="Submit" />
      <input type="reset" name="btn_reset" value="Clear" />
      </td>
    </tr>
  </table>
</form>
</div>

<div class="table-container">
<h1>Place List</h1>
<table>
    <tr>
      <th>SI No</th>
      <th>District</th>
      <th>Place</th>
      <th>Action</th>
    </tr>
    <?php
	$i=0;
	$selQry="select * from tbl_place p inner join tbl_district d on p.district_id=d.district_id";
	$row=$Con->query($selQry);
	while($data=$row->fetch_assoc())
	{
		$i++;
	?>
    <tr>
      <td><?php echo $i ?> </td>
      <td><?php echo $data['district_name'] ?></td>
      <td><?php echo $data['place_name'] ?></td>
      <td>
      <a href="Place.php?Eid=<?php echo $data['place_id']?>">Edit</a> |
      <a href="Place.php?Did=<?php echo $data['place_id']?>">Delete</a>
      </td>
    </tr>
   <?php
	}
   ?>
</table>
</div>

<?php include("Footer.php"); ?>
