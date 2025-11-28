<?php @session_start();
if(isset($_SESSION['uname'])  && $_SESSION['utype']=='admin')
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
               <h1>Order Information</h1>
               <hr>
   <table border="1">
    <tr>
    <th>S.NO</th> <th>Order by</th> <th>Order Amount</th> <th>Order Date</th> <th>Order Status</th> <th>Last Updated date</th> 
    </tr>
         
    <?php
      
      include("connectdb.php");
      $usr=$_SESSION["uname"];
      $rsCart=mysqli_query($con,"select * from order_main order by order_id desc");
      $total=0;
      $cnt=0;

      while($row=mysqli_fetch_array($rsCart)){
       $cnt=$cnt+1;
       $id=$row["order_id"];

        echo("<tr>");

       echo("<td>");
       echo("$cnt");
       echo("</td>");

       echo("<td>");
       echo("<a href='displayBill.php?lid=$id'>".$row["order_by"]."</a>");
       echo("</td>");

       echo("<td>");
       echo($row["order_amount"]);
       echo("</td>");

       
      

      

       echo("<td>");
       echo($row["order_date"]);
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
        <form action="updateOrderStatus.php" method="get">
            <input type="hidden" name="txtId" value="<?=$id?>">
            <select name="cmbStatus" id="status">
            <option <?=$a1?>>initiate</option>
            <option <?=$a2?>>dispatch</option>
            <option <?=$a3?>>delievered</option>
            <option <?=$a4?>>return</option>
            <option <?=$a5?>>cancel</option>
            </select>
            <input type="submit" value="ok" id="btnstatus">
       </form>
       <?php

       
       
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

