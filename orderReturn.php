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
     <th>Order Amount</th> <th>Order Date</th> <th>Billing Address</th> <th>Order Description</th> <th>Last Updated Date</th>
    </tr>
         
    <?php
      
      $usr=$_SESSION['uname'];
      include("connectdb.php");
      $usr=$_SESSION["uname"];
      $rsCart=mysqli_query($con,"select * from order_main where  order_status in ('delievered') and adddate(order_update_date,10) >=now() and order_by='$usr' order by order_id desc");
      $total=0;
      $cnt=0;

      while($row=mysqli_fetch_array($rsCart)){
       $cnt=$cnt+1;
       $id=$row["order_id"];

        echo("<tr>");

       echo("<td>");
       echo("$cnt");
       echo("</td>");
       
       $did=$row["order_id"];
       echo("<td>");
       echo($row["order_id"]);
       echo("</td>");

       echo("<td>");
       $a1="";
       $a2="";
       $a3="";
       $a4="";
       $a5="";
       if($row["order_status"]=="initiate")
        $a1="selected";
        if($row["order_status"]=="dispatch")
        $a2="selected";
        if($row["order_status"]=="delievered")
        $a3="selected";
        if($row["order_status"]=="return")
        $a4="selected";
        if($row["order_status"]=="cancel")
        $a5="selected";
         
        ?>
        <form action="returnOrderbyUser.php" method="get">
            <input type="hidden" name="txtId" value="<?=$id?>">
            <select name="cmbStatus" id="status" disabled style="color:black;">
            <option <?=$a1?>>initiate</option>
            <option <?=$a2?>>dispatch</option>
            <option <?=$a3?>>delievered</option>
            <option <?=$a4?>>return</option>
            <option <?=$a5?>>cancel</option>
            </select>
            <input type="submit" value="Return Order" id="btnstatus">
       </form>
       <?php
       echo("</td>");

       
     

      
       echo("<td>");
       echo($row["order_date"]);
       echo("</td>");

       echo("<td>");
       echo($row['billing_address']);
       echo("</td>");


       echo("<td>");
       echo("<a href='orderDesc.php?did=$did'>Click Here</a>");
       echo("</td>");

       echo("<td>");
       echo($row["order_update_date"]);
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

