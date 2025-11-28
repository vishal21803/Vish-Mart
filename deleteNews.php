<?php

  $deleteid=$_REQUEST["deleteid"];

  include("connectdb.php");

  mysqli_query($con,"delete from news_info where news_id='$deleteid'");

 header("location:displayNews.php");
?>