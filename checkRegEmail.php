<?php

$dt=$_REQUEST['em'];

include("connectdb.php");

$rs=mysqli_query($con,"select * from customer_info where cust_email='$dt' ");

if(mysqli_num_rows($rs)==0){
    echo("This Email is Available");
}else{
    echo("This Email is Already Registerd");

}
?>