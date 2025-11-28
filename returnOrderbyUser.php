<?php 
$a=$_REQUEST["txtId"];
include("connectdb.php");
mysqli_query($con,"update order_main set order_status='return',order_update_date=now() where order_id='$a'");
header("location:orderReturn.php");
?>