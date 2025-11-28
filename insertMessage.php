<?php @session_start();

$a=$_REQUEST["catParent"];
$b=$_REQUEST['subject'];
$c=$_FILES['attachment'];
$d=$_REQUEST['message'];
$usr=$_SESSION['uname'];

if($c["name"]!=null){
$img=time()."_".$c["name"];
move_uploaded_file($c["tmp_name"],"D:\\wamp64\\www\\vish-mart\\attachment\\".$img);
}
include("connectdb.php");

mysqli_query($con,"insert into message_info(msg_sender,msg_receiver,msg_subject,msg_attachment,message,msg_date) values('$usr','$a','$b','$img','$d',now())");

if($_SESSION['utype']=='user')
header("location:userCompose.php?regmsg=1");

else
    header("location:adminCompose.php?regmsg=1");




?>