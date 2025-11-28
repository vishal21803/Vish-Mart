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
       
<div id="catForm">
    <?php
    if(isset($_REQUEST["regmsg"])){
      echo("<div id=respond>");
      
      if($_REQUEST["regmsg"]==1){
   
    echo("Your Category is Stored in our Database.");
      }
    echo("</div>");
      
    }
    
    ?>


  <form action="insertCategory.php" method="post" enctype="multipart/form-data">

  <label for="">Enter Category Name:</label>
  <input type="text" name="txtName" id="">

  <label for="">Enter Display Name:</label>
  <input type="text" name="txtDname" id="">

  <label for="">Upload Category Image:</label>
  <input type="file" name="imageFile" id="">

  <label for="">Choose Category Type:</label>
  <select name="catType" >
    <option value="Primary">Primary</option>
    <option value="Secondary">Secondary</option>

  </select>

  <label for="">Choose Parent Category:</label>
  <select name="catParent" >
    <option value="0">Select Parent Category</option>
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













