<?php
 include("header.php");
?>

<div id="container" >
    <div id="adminContainer">
    
    <div id="leftSection">
      <?php
      include("adminMenu.php")
      
      
      ?>
    </div>

    <div id="rightSection">
       
<div id="prodForm">
    <?php
    if(isset($_REQUEST["regmsg"])){
      echo("<div id=respond>");
      
      if($_REQUEST["regmsg"]==1){
   
    echo("Your Prodcut is Stored in our Database.");
      }
    echo("</div>");
      
    }
    
    ?>


  <form action="insertProduct.php" method="post" enctype="multipart/form-data">

  <label for="">Enter Product Name:</label>
  <input type="text" name="txtName" id="">

  <label for="">Enter Prodcut Rate:</label>
  <input type="text" name="txtRate" id="">

  <label for="">Enter Discount(in %):</label>
  <input type="text" name="txtDiscount" id="">

  <label for="">Upload Product Image:</label>
  <input type="file" name="imageFile" id="">

  <label for="">Choose Product Category:</label>
  <select name="catParent" >
    <option value="0">Select Product Category</option>
    <?php
    include("connectdb.php");
    $rsCat=mysqli_query($con,"select * from category_info order by category_name");
    while($row=mysqli_fetch_array($rsCat)){
            $cid=$row["category_id"];
            $cname=$row["category_name"];
            echo("<option value='$cid'>$cname</option>");
            
    }
    
    
    ?>
  </select>

  <label for="">Enter Product Details:</label>
  <textarea name="txtDetails" rows="5"></textarea>



 
  


  <div id="buttonGrp">
  <input type="submit" value="OK">
  <input type="reset" value="Cancel">

  </div>




  </form>


  </div>
    </div>
    
</div>
 

</div>

  

<?php
 include("footer.php");
?>













