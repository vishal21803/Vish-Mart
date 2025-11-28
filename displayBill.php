<?php @session_start();
 include("header.php");
?>

<div id="container" >
 <div id="tableContainer">
   
   <table border="1">
    <tr>
    <th>S.NO</th> <th>Item Name</th> <th>Item Image</th> <th>Item Rate</th> <th>Item Quantity</th> <th>Amount</th> 
    </tr>
         
    <?php
      $lid=$_REQUEST["lid"];

      include("connectdb.php");
      $usr=$_SESSION["uname"];

      $rsCart=mysqli_query($con,"select prod_name,prod_img,item_rate,item_quantity,billing_address from order_main,order_details,product_info,customer_info where order_main.order_id=order_details.reference_id and customer_info.cust_username=order_main.order_by and order_details.item_id=product_info.prod_id and order_main.order_id='$lid'") or die("Query Error");

      $total=0;
      $cnt=0;

      while($row=mysqli_fetch_array($rsCart)){
        
       $addr=$row["billing_address"];
       $cnt=$cnt+1;
        echo("<tr>");
     
       echo("<td>");
       echo("$cnt");
       echo("</td>");

       echo("<td>");
       echo($row["prod_name"]);
       echo("</td>");

       $img=$row["prod_img"];
       echo("<td>");
       echo("<img src='.\\collection\\$img' width='70' height='70'>");
       echo("</td>");

       echo("<td>");
       echo($row["item_rate"]);
       echo("</td>");

       echo("<td>");
       echo($row["item_quantity"]);
       echo("</td>");

       $amt=$row["item_rate"]*$row["item_quantity"];
       $total=$amt+$total;

       echo("<td>");
       echo("$amt");
       echo("</td>");
 
      
       

echo("</tr>");

}
echo("<tr><td id='amt' colspan='5'>Amount</td><td colspan='2'>$total</td></tr>");




    ?>
   </table>
  
   <div id="editAddress">
    
   <form action="" method="post" enctype="multipart/form-data">

   <label for="">Billing Address</label>
   <textarea name="txtAddress" id="" rows="15" disabled><?= $addr ?></textarea>

   <input type="hidden" value="<?=$total?>" name="total">
    
   
    <div id="buttonGrp">
   <input type="submit" value="Print Bill">
 
   </div>
 
     </form>
  </div>
 
  
   </div>


</div>

  

<?php
 include("footer.php");
?>