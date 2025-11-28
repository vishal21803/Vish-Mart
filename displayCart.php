<?php @session_start();
 include("header.php");
?>

<div id="container" >
 <div id="tableContainer">
   
   <table border="1">
    <tr>
    <th>S.NO</th> <th>Name</th> <th>Image</th> <th>Rate</th> <th>Quantity</th> <th>Amount</th> <th>Status</th> 
    </tr>
         
    <?php
      
      include("connectdb.php");
      $usr=$_SESSION["uname"];
      $rsCart=mysqli_query($con,"select prod_name,prod_img,cart_id,cart_quantity,cart_rate from cart_info,product_info where cart_item=prod_id and cart_info.create_by='$usr'");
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

       $img=$row["prod_img"];
       echo("<td>");
       echo("<img src='.\\collection\\$img' width='70' height='70'>");
       echo("</td>");

       echo("<td>");
       echo($row["cart_rate"]);
       echo("</td>");

       echo("<td>");
       echo($row["cart_quantity"]);
       echo("</td>");

       $amt=$row["cart_rate"]*$row["cart_quantity"];
       $total=$amt+$total;

       echo("<td>");
       echo("$amt");
       echo("</td>");
 
       $id=$row["cart_id"];
       echo("<td>");
       echo("<a href='deleteCart.php?cartid=$id'>Delete</a>");
       echo("</td>");

echo("</tr>");

}
echo("<tr><td id='amt' colspan='5'>Amount</td><td colspan='2'>$total</td></tr>");




    ?>
   </table>


 </div>

 <div id="placeOrder">
    <a href="orderPlaceDetails.php">Place Order</a>
</div>

</div>

  

<?php
 include("footer.php");
?>