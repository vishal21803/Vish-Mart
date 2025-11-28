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
               <h1>Order Description</h1>
               <hr>
   <table border="1">
    <tr>
    <th>S.NO</th> <th>Item Name </th>
     <th>Item rate</th> <th>Image</th> <th>Item Quantity</th> <th>Item Details</th>
    </tr>
         
    <?php
      $desc=$_REQUEST["did"];
      $usr=$_SESSION['uname'];
      include("connectdb.php");
      $usr=$_SESSION["uname"];
      $rsCart=mysqli_query($con,"select prod_name,prod_img,item_quantity,item_rate,prod_details from order_main,order_details,product_info where order_main.order_id='$desc' and order_details.reference_id='$desc' and order_details.item_id=product_info.prod_id and order_main.order_by='$usr' ");
      $total=0;
      $cnt=0;

      while($row=mysqli_fetch_array($rsCart)){
       $cnt=$cnt+1;
        echo("<tr>");

       echo("<td>");
       echo("$cnt");
       echo("</td>");

       echo("<td>");
       echo($row["prod_name"]);
       echo("</td>");

       echo("<td>");
       echo($row["item_rate"]);
       echo("</td>");

       
     

      
       $img=$row["prod_img"];
       echo("<td>");
       echo("<img src='.\\collection\\$img' width='70' height='70'>");
       echo("</td>");

       echo("<td>");
       echo($row['item_quantity']);
       echo("</td>");


       echo("<td>");
       echo($row['prod_details']);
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

