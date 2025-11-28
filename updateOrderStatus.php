<?php

$a=$_REQUEST["txtId"];
$b=$_REQUEST["cmbStatus"];
include("connectdb.php");
mysqli_query($con,"update order_main set order_status='$b' ,order_update_date=now() where order_id='$a'");

header("location:orderInfoForAdmin.php");





?>