<?php
include("../Assets/Connection/Connection.php");
include("Header.php");

if(isset($_GET['Aid']))
{
	$upQry="update tbl_eventmanagement set eventmanagement_status=1 where eventmanagement_id='".$_GET['Aid']."'";
	if($Con->query($upQry))
	{
		?>
        <script>
		alert("Event Management Accepted Successfully");
		window.location="EventManagementVerification.php";
		</script>
        <?php
	}
}

if(isset($_GET['Rid']))
{
	$upQry="update tbl_eventmanagement set eventmanagement_status=2 where eventmanagement_id='".$_GET['Rid']."'";
	if($Con->query($upQry))
	{
		?>
        <script>
		alert("Event Management Rejected Successfully");
		window.location="EventManagementVerification.php";
		</script>
        <?php
	}
}
?>

<style>
.table-container {
    width: 95%;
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
.btn {
    padding: 5px 10px;
    border-radius: 5px;
    color: #fff;
    text-decoration: none;
    font-size: 12px;
}
.btn-accept {
    background-color: #28a745;
}
.btn-reject {
    background-color: #dc3545;
}
img {
    border-radius: 5px;
    max-width: 100px;
    height: auto;
}
</style>

<form id="form1" name="form1" method="post" action="">

<div class="table-container">
<h1>Pending Event Management List</h1>
<table>
    <tr>
      <td>SI No</td>
      <td>Name</td>
      <td>Email</td>
      <td>Contact</td>
      <td>Address</td>
      <td>Photo</td>
      <td>Proof</td>
      <td>District</td>
      <td>Place</td>
      <td>Management Type</td>
      <td>Action</td>
    </tr>
     <?php
	$i=0;
	$selQry="select * from tbl_eventmanagement e 
	inner join tbl_place p on e.place_id=p.place_id 
	inner join tbl_district d on p.district_id=d.district_id
	inner join tbl_managementtype t on e.managementtype_id=t.managementtype_id
	where eventmanagement_status=0";
	$row=$Con->query($selQry);
	while($data=$row->fetch_assoc())
	{
		$i++;
	?>
    <tr>
      <td><?php echo $i ?></td>
      <td><?php echo $data['eventmanagement_name']?></td>
      <td><?php echo $data['eventmanagement_email']?></td>
      <td><?php echo $data['eventmanagement_contact']?></td>
      <td><?php echo $data['eventmanagement_address']?></td>
      <td><img src="../Assets/Files/EventManagement/Photo/<?php echo $data['eventmanagement_photo']?>" /></td>
      <td><img src="../Assets/Files/EventManagement/Proof/<?php echo $data['eventmanagement_proof']?>" /></td>
      <td><?php echo $data['district_name']?></td>
      <td><?php echo $data['place_name']?></td>
      <td><?php echo $data['managementtype_name']?></td>
      <td>
      <a href="EventManagementVerification.php?Aid=<?php echo $data['eventmanagement_id']?>" class="btn btn-accept">Accept</a> |
      <a href="EventManagementVerification.php?Rid=<?php echo $data['eventmanagement_id']?>" class="btn btn-reject">Reject</a>
      </td>
    </tr>
    <?php
	}
	?>
</table>
</div>

<div class="table-container">
<h1>Accepted Event Management List</h1>
<table>
    <tr>
      <td>SI No</td>
      <td>Name</td>
      <td>Email</td>
      <td>Contact</td>
      <td>Address</td>
      <td>Photo</td>
      <td>Proof</td>
      <td>District</td>
      <td>Place</td>
      <td>Management Type</td>
      <td>Action</td>
    </tr>
     <?php
	$i=0;
	$selQry="select * from tbl_eventmanagement e 
	inner join tbl_place p on e.place_id=p.place_id 
	inner join tbl_district d on p.district_id=d.district_id
	inner join tbl_managementtype t on e.managementtype_id=t.managementtype_id
	where eventmanagement_status=1";
	$row=$Con->query($selQry);
	while($data=$row->fetch_assoc())
	{
		$i++;
	?>
    <tr>
      <td><?php echo $i ?></td>
      <td><?php echo $data['eventmanagement_name']?></td>
      <td><?php echo $data['eventmanagement_email']?></td>
      <td><?php echo $data['eventmanagement_contact']?></td>
      <td><?php echo $data['eventmanagement_address']?></td>
      <td><img src="../Assets/Files/EventManagement/Photo/<?php echo $data['eventmanagement_photo']?>" /></td>
      <td><img src="../Assets/Files/EventManagement/Proof/<?php echo $data['eventmanagement_proof']?>" /></td>
      <td><?php echo $data['district_name']?></td>
      <td><?php echo $data['place_name']?></td>
      <td><?php echo $data['managementtype_name']?></td>
      <td>
      <a href="EventManagementVerification.php?Rid=<?php echo $data['eventmanagement_id']?>" class="btn btn-reject">Reject</a>
      </td>
    </tr>
    <?php
	}
	?>
</table>
</div>

<div class="table-container">
<h1>Rejected Event Management List</h1>
<table>
    <tr>
      <td>SI No</td>
      <td>Name</td>
      <td>Email</td>
      <td>Contact</td>
      <td>Address</td>
      <td>Photo</td>
      <td>Proof</td>
      <td>District</td>
      <td>Place</td>
      <td>Management Type</td>
      <td>Action</td>
    </tr>
     <?php
	$i=0;
	$selQry="select * from tbl_eventmanagement e 
	inner join tbl_place p on e.place_id=p.place_id 
	inner join tbl_district d on p.district_id=d.district_id
	inner join tbl_managementtype t on e.managementtype_id=t.managementtype_id
	where eventmanagement_status=2";
	$row=$Con->query($selQry);
	while($data=$row->fetch_assoc())
	{
		$i++;
	?>
    <tr>
      <td><?php echo $i ?></td>
      <td><?php echo $data['eventmanagement_name']?></td>
      <td><?php echo $data['eventmanagement_email']?></td>
      <td><?php echo $data['eventmanagement_contact']?></td>
      <td><?php echo $data['eventmanagement_address']?></td>
      <td><img src="../Assets/Files/EventManagement/Photo/<?php echo $data['eventmanagement_photo']?>" /></td>
      <td><img src="../Assets/Files/EventManagement/Proof/<?php echo $data['eventmanagement_proof']?>" /></td>
      <td><?php echo $data['district_name']?></td>
      <td><?php echo $data['place_name']?></td>
      <td><?php echo $data['managementtype_name']?></td>
      <td>
      <a href="EventManagementVerification.php?Aid=<?php echo $data['eventmanagement_id']?>" class="btn btn-accept">Accept</a>
      </td>
    </tr>
    <?php
	}
	?>
</table>
</div>

</form>

<?php include("Footer.php"); ?>
