<?php @session_start();

$a=$_REQUEST["txtName"];
$b=$_REQUEST["txtDname"];
$c=$_FILES["imageFile"];
$d=$_REQUEST["catType"];

$usr=$_SESSION["uname"];


if($d=='Primary'){
    $e=0;
}else{
    $e=$_REQUEST["catParent"];
}

$img=time()."_".$c["name"];
move_uploaded_file($c["tmp_name"],"D:\\wamp64\\www\\vish-mart\\collection\\".$img);



include("connectdb.php");

mysqli_query($con,"insert into category_info(category_name,category_dname,category_img,category_type,parent_category,reg_date,create_by) values('$a','$b','$img','$d','$e',NOW(),'$usr')");

header("location:categoryForm.php?regmsg=1");








?>