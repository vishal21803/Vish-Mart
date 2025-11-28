<?php @session_start();
if(isset($_SESSION['uname']))
{
 include("header.php");
?>

<div id="container" >
    <div id="adminContainer">
    
    <div id="leftSection">
      <?php
        if($_SESSION['utype']=='user'){
          include('userMenu.php');
        }else{
         include('adminMenu.php');
        }
      
      
      ?>
    </div>

    <div id="rightSection">
    <div id="tableContainer">
               <h1>Inbox Messages</h1>
               <hr>
   <table border="1">
    <tr>
    <th>S.NO</th> <th>Sender</th> <th>Attatchment</th> <th>Subject</th> <th>Rec. Date</th> <th>Status</th> 
    </tr>
         
    <?php
      
      include("connectdb.php");
      $usr=$_SESSION["uname"];
      $rsCart=mysqli_query($con,"select * from message_info where msg_receiver='$usr' order by msg_id");
      $total=0;
      $cnt=0;

      while($row=mysqli_fetch_array($rsCart)){
       $cnt=$cnt+1;
        echo("<tr>");

       echo("<td>");
       echo("$cnt");
       echo("</td>");

       echo("<td>");
       echo($row["msg_sender"]);
       echo("</td>");

       
       echo("<td>");
       $img=$row["msg_attachment"];
       if($img!=null){
       echo("<a href='.\\attachment\\$img' download><img src='.\\attachment\\pin.png' width='60' height='60'></a>");
       }
       echo("</td>");

       echo("<td>");
       $id=$row["msg_id"];
       echo("<a href='messageDetails.php?mid=$id'>".$row["msg_subject"]."</a>");
       echo("</td>");

       echo("<td>");
       echo($row["msg_date"]);
       echo("</td>");

      
 
       
       echo("<td>");
       echo("<a href='deleteCart.php?msgid=$id'>Delete</a>");
       echo("</td>");

echo("</tr>");

}




    ?>
   </table>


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

