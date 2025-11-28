<?php @session_start();

$a=$_REQUEST["txtName"];
$b=$_REQUEST["txtRate"];
$c=$_FILES["imageFile"];
$d=$_REQUEST["txtDiscount"];
$e=$_REQUEST["txtDetails"];
$f=$_REQUEST["catParent"];
$usr=$_SESSION["uname"];



$img=time()."_".$c["name"];
move_uploaded_file($c["tmp_name"],"D:\\wamp64\\www\\vish-mart\\collection\\".$img);



include("connectdb.php");

mysqli_query($con,"insert into product_info(prod_name,parent_cat_id,prod_rate,prod_img,prod_discount,prod_details,create_by,reg_date) values('$a','$f','$b','$img','$d','$e','$usr',NOW())");

header("location:productForm.php?regmsg=1");








?>