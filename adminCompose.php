<?php @session_start();
if(isset($_SESSION['uname']) && $_SESSION['utype']=='admin')
{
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
   
    echo("Your Message has been sent.");
      }
    echo("</div>");
      
    }
    
    ?>


  <form action="insertMessage.php" method="post" enctype="multipart/form-data">

  <label for="">To:</label>
  <select name="catParent" >
    <option value="0">Choose User Here</option>
    <?php
    include("connectdb.php");
    $rsCat=mysqli_query($con,"select * from customer_info where user_type='user' order by cust_name");
    while($row=mysqli_fetch_array($rsCat)){
            $cid=$row["cust_username"];
            $cname=$row["cust_name"];
            echo("<option value='$cid'>$cname</option>");
            
    }
    
    
    ?>
  </select>

  <label for="">Subject</label>
  <input type="text" name="subject" id="">

  <label for="">Upload Attachment:</label>
  <input type="file" name="attachment" id="">

  <label for="">Message</label>
  <textarea name="message" rows="8" id=""></textarea>
  

  
 
  


  <div id="buttonGrp">
  <input type="submit" value="Send">
  <input type="reset" value="Cancel">

  </div>




  </form>


  </div>
    </div>
    
</div>
 

</div>

  

<?php
 include("footer.php");
}
else{
    header("location:loginForm.php");
}
?>














