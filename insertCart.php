<?php @session_start();
   
    $qty=$_REQUEST["txtQuantity"];
    $rt=$_SESSION["rate"];
    $itm=$_SESSION["item"];
    $usr=$_SESSION["uname"];


   include("connectdb.php");

   mysqli_query($con,"insert into cart_info(cart_quantity,cart_item,cart_rate,create_by,reg_date) values('$qty','$itm','$rt','$usr',NOW())") or die("Query Error");

   header("location:displayCart.php")





?>