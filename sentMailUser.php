<?php @session_start();
if(isset($_SESSION['uname']) && $_SESSION['utype']=='user')
{
 include("header.php");
 $uname=$_SESSION['uname'];
?>

<div id="container" >
    <div id="adminContainer">
    
    <div id="leftSection">
      <?php
      include("userMenu.php")
      
      
      ?>
    </div>

    <div id="rightSection">
      
      <div id="tableContainer">
      <h1>Sent Mail</h1>
      <hr>
    <?php

include("connectdb.php");

$rsSent=mysqli_query($con,"select * from message_info where msg_sender='$uname' ");



echo("<table border='1' cellspacing='20px'>");

echo("<tr><th>S.No</th><th>Send To</th> <th>Heading</th> <th>Message Date</th> <th>Message</th> ");
$cnt=0;

while( $row=mysqli_fetch_array($rsSent) ) //1D Array
{
$cnt++;
echo("<tr>");
  
echo("<td>");
echo($cnt);
echo("</td>");

echo("<td>");
echo($row["msg_receiver"]);
echo("</td>");

echo("<td>");
echo($row["msg_subject"]);

echo("</td>");

echo("<td>");
echo($row["msg_date"]);

echo("</td>");

echo("<td>");
echo($row["message"]);

echo("</td>");









echo("</tr>");

}

echo("</table>");



?>
</div>
    </div>
    
</div>
 

</div>

  

<?php
 include("footer.php");
}
 else{
  header("location:index.php");
 }
?>



