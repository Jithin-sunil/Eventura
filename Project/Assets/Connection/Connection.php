<?php
$Server="localhost";
$User="root";
$Password="";
$Db="db_eventura";
$Con=mysqli_connect($Server,$User,$Password,$Db);
if(!$Con)
{
	echo "Connection Error";
}
?>