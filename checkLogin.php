<?php @session_start();
 
 $a=$_REQUEST["userName"];
 $b=$_REQUEST["passWord"];

 include("connectdb.php");

 $rsCust=mysqli_query($con,"select * from customer_info where cust_username='$a' ");

 if(mysqli_num_rows($rsCust)==0){
    header("location:loginForm.php?regmsg=1");
 }
 else{
      $row=mysqli_fetch_array($rsCust);
      if($row["cust_pass"]==$b){
        
        $_SESSION['uname']=$a;
        
        if($row["user_type"]=='user'){
            
            $_SESSION['utype']='user';
            header("location:userChoice.php");
        }

        elseif($row["user_type"]=='admin'){
            
            $_SESSION['utype']='admin';
            header("location:adminChoice.php");
        }
      }
      else{
        header("location:loginForm.php?regmsg=2");

      }


 }


?>