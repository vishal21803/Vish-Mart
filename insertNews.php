<?php

$a=$_REQUEST["txthline"];
$b=$_REQUEST["txtdesc"];

include("connectdb.php");
mysqli_query($con,"insert into news_info(news_headline,news_description,news_date,create_by) values('$a','$b',now(),'Admin')");

header("location:newsForm.php?regmsg=1");




?>