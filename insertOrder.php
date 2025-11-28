<?php @session_start();

$addr=$_REQUEST['txtAddress'];
$usr=$_SESSION['uname'];
$amt=$_REQUEST['total'];

include("connectdb.php");
mysqli_query($con,"insert into order_main(order_by,order_amount,billing_address,order_date,order_status,order_update_date) values('$usr','$amt','$addr',now(),'initiate',now())") or die("error -1");


$id=mysqli_insert_id($con);




$rsCart=mysqli_query($con,"select * from cart_info where create_by='$usr'");

while($row=mysqli_fetch_array($rsCart)){
    $qty=$row['cart_quantity'];
    $rate=$row['cart_rate'];
    $itemid=$row['cart_item'];
    mysqli_query($con,"insert into order_details(reference_id,item_id,item_quantity,item_rate) values('$id','$itemid','$qty','$rate')") or die("error -2");

}

mysqli_query($con,"delete from cart_info where create_by='$usr'");

header("location:displayBill.php?lid=$id");


?>