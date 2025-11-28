<?php @session_start();

$a=$_REQUEST["txtUserName"];
$b=$_REQUEST["txtPassword"];

include("connectdb.php");

$rsCust=mysqli_query($con,"select * from customer_info where cust_username='$a'");

if(mysqli_num_rows($rsCust)==0){
    header("location:newLoginForm.php?regmsg=1");
}
else
{
    $row=mysqli_fetch_array($rsCust);
    if($row["cust_pass"]==$b){
        
        $_SESSION['uname']=$a;
        if($row["user_type"]=='user'){
            
            $_SESSION['utype']='user';
            header("location:quantityForCartForm.php");

        }
        else if($row["user_type"]=='admin'){
           
            $_SESSION['utype']='admin';
            header("location:quantityForCartForm.php");

        }
    }
    else{
        header("location:newLoginForm.php?regmsg=2");

    }
}




?>