<?php @session_start();

$_SESSION["item"]=$_REQUEST["itemid"];
$_SESSION["rate"]=$_REQUEST["rate"];

if(isset($_SESSION['uname'])){
    header("location:quantityForCartForm.php");
}
else{
    header("location:newLoginForm.php");
}






?>