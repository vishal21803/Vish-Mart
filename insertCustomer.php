<?php

$a=$_REQUEST["txtName"];
$b=$_REQUEST["txtEmail"];
$c=$_REQUEST["txtMobile"];
$d=$_REQUEST["txtAddress"];
$e=$_REQUEST["txtUserName"];
$f=$_REQUEST["txtPass"];

// include("connectdb.php");

// mysqli_query($con,"insert into customer_info(cust_name,cust_email,cust_mobile,cust_address,cust_username,cust_pass,cust_date,user_type) values('$a','$b','$c','$d','$e','$f',NOW(),'user')");

include_once("myLibrary.php");
insertTable("insert into customer_info(cust_name,cust_email,cust_mobile,cust_address,cust_username,cust_pass,cust_date,user_type) values('$a','$b','$c','$d','$e','$f',NOW(),'user')");

header("location:customerForm.php?regmsg=1");





?>