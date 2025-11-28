<?php
$a=$_REQUEST["txtName"];
$b=$_REQUEST["txtDiscount"];
$c=$_REQUEST["startDate"];
$d=$_REQUEST["endDate"];
$e=$_REQUEST["catParent"];
$str="";

include("connectdb.php");

function getChilds($p){
    $GLOBALS["str"]=$GLOBALS["str"].$p."-";
    $rscat=mysqli_query($GLOBALS["con"],"select category_id from category_info where parent_category='$p'");
    while($row=mysqli_fetch_array($rscat)){
        getChilds($row["category_id"]);
    }
    return $GLOBALS["str"];
}

$tmpdt=strtotime("1 day",strtotime($d));
$newdate=date('Y-m-d',$tmpdt);

$childs= getChilds($e);
$newChilds=substr($childs,0,strlen($childs)-1);

mysqli_query($con,"insert into offer_info(offer_name,offer_discount,start_date,end_date,parent_cat,reg_date) values('$a','$b','$c','$newdate','$newChilds',NOW())");

header("location:offerForm.php?regmsg=1");

?>