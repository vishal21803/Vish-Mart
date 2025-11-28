<?php

  $cartid=$_REQUEST["cartid"];

  include("connectdb.php");

  mysqli_query($con,"delete from cart_info where cart_id='$cartid'");

 header("location:displayCart.php");
?>