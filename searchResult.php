<?php
 include("header.php");
?>

<div id="container" >

<div id="catContainer">
  <?php
  
  $search=$_REQUEST["search"];

  include("connectdb.php");
   
  if(isset($_REQUEST["category_id"])){
        $prid=$_REQUEST["category_id"];
  }
  else{
   $prid=0;
  }

  $rsCat=mysqli_query($con,"select * from category_info where category_name like '%$search%' ");
  while($row=mysqli_fetch_array($rsCat)){
   $id=$row["category_id"];
   $img=$row["category_img"];

   echo("<div id='category'>");
   echo("<a href='index.php?category_id=$id'>");
   echo($row["category_dname"]."<br><br>");
   echo("<img src='collection/$img' width='130' height='130' border='3' padding='40px'>");
   echo("</a>");
   echo("</div>");
  }

  
  
  
  ?>





   </div>

   <hr>
   
   <div id="prodContainer">
  <?php
    
    $search=$_REQUEST["search"];

  include("connectdb.php");
   
  if(isset($_REQUEST["category_id"])){
        $prid=$_REQUEST["category_id"];
  }
  else{
   $prid=0;
  }

  $rsProd=mysqli_query($con,"select * from product_info where prod_name like '%$search%' ");
  while($row=mysqli_fetch_array($rsProd)){
   $pid=$row["prod_id"];
   $pimg=$row["prod_img"];

   echo("<div id='product'>");
   echo("<a href='index.php?product_id=$pid'>");
   echo($row["prod_name"]."<br><br>");
   echo("<img src='collection/$pimg' width='130' height='130' border='3' padding='40px'>");
   echo("</a><br><br>");

   
   $itemDis=$row['prod_discount'];
   $rsOffer=mysqli_query($con,"select * from offer_info where now()>=start_date and now()<=end_date");

   while($rowoffer=mysqli_fetch_array($rsOffer)){
      $categories=$rowoffer['parent_cat'];
      $array_categories=explode("-",$categories);

      if(in_array($prid,$array_categories)){
            $itemDis=$itemDis+$rowoffer['offer_discount'];
      }
   }

   echo("MRP: <s>".$row['prod_rate']."</s><br><br>");
   $discount=$row['prod_rate']- $row['prod_rate']*$itemDis/100;
   echo("Discount Rate:".$discount."<br><br>");
   echo("<div class='itemDetail'>".$row['prod_details']."</div>");
   echo("</a>");
   echo("<div id='addCart'><a href='checkAlreadyLoginForCart.php?itemid=$pid&rate=$discount'> Add to Cart</a> </div>");

   echo("</div>");
  }

  
  
  
  ?>





   </div>

   
  


</div>

  

<?php
 include("footer.php");
?>