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
               <h1>Return Orders</h1>
               <hr>
   <table border="1">
    <tr>
    <th>S.NO</th> <th>Order ID</th>
     <th>Order Amount</th> <th>Order Date</th> <th>Billing Address</th> 
    </tr>
         
    <?php
      
      $usr=$_SESSION['uname'];
      include("connectdb.php");
      $usr=$_SESSION["uname"];
      $rsCart=mysqli_query($con,"select * from order_main where  order_status='cancel and order_by='$usr' ");
      $total=0;
      $cnt=0;

      while($row=mysqli_fetch_array($rsCart)){
       $cnt=$cnt+1;
        echo("<tr>");

       echo("<td>");
       echo("$cnt");
       echo("</td>");

       echo("<td>");
       echo($row["order_id"]);
       echo("</td>");

       echo("<td>");
       echo($row["order_amount"]);
       echo("</td>");

       
     

      
       echo("<td>");
       echo($row["order_date"]);
       echo("</td>");

       echo("<td>");
       echo($row['billing_address']);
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

