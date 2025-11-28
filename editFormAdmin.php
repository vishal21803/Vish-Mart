<?php @session_start();
if(isset($_SESSION['uname']) && $_SESSION['utype']=='admin')
{
 include("header.php");
 include("connectdb.php");

 $usr=$_SESSION['uname'];
 $rsCust=mysqli_query($con,"select * from customer_info where cust_username='$usr' ");
 while($row=mysqli_fetch_array($rsCust)){
          
$a=$row["cust_name"];
$b=$row["cust_email"];

$c=$row["cust_mobile"];
$d=$row["cust_address"];
$e=$row["cust_username"];
$f=$row["cust_pass"];
$usr=$_SESSION['uname'];
 }
?>

<div id="container" >
    <div id="adminContainer">
    
    <div id="leftSection">
      <?php
      include("adminMenu.php")
      
      
      ?>
    </div>

    <div id="rightSection">
    <div id="editForm">
    <?php
    if(isset($_REQUEST["regmsg"])){
      echo("<div id=respond>");
      
      if($_REQUEST["regmsg"]==1){
   
    echo("Your Profile has been Updated.");
      }
    echo("</div>");
      
    }
    
    ?>

  
  <form action="updateCustomer.php" method="get">

  <label for="">Edit Your Name:</label>
  <input type="text" name="txtName" id="" value="<?php   echo($a);   ?>">

  <label for="">Edit Your Email:</label>
  <input type="text" name="txtEmail" id=""  value="<?php   echo($b);   ?>">

  <label for="">Edit Your Mobile Number:</label>
  <input type="text" name="txtMobile" id=""  value="<?php   echo($c);   ?>">

  <label for="">Edit Your Address:</label>
  <textarea name="txtAddress" id="" rows="5"  ><?php   echo($d);   ?></textarea>

  
  <label for="">Edit Your UserName:</label>
  <input type="text" name="txtUserName" id=""  value="<?php   echo($e);   ?>">

  <label for="">Edit Your Password:</label>
  <input type="text" name="txtPass" id=""  value="<?php   echo($f);   ?>">


  <div id="buttonGrp">
  <input type="submit" value="Update">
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
  header("location:index.php");
 }
?>

