<?php @session_start();

$a=$_REQUEST["txtName"];
$b=$_REQUEST["txtEmail"];
$c=$_REQUEST["txtMobile"];
$d=$_REQUEST["txtAddress"];
$e=$_REQUEST["txtUserName"];
$f=$_REQUEST["txtPass"];
$usr=$_SESSION['uname'];

include("connectdb.php");

mysqli_query($con,"update customer_info set cust_name='$a',cust_email='$b',cust_mobile='$c',cust_address='$d',cust_username='$e',cust_pass='$f' WHERE cust_username='$usr' ");


if($_SESSION['utype']=='admin')
header("location:editFormAdmin.php?regmsg=1");
else
header("location:editFormUser.php?regmsg=1");



?>