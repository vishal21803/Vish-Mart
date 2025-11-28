<?php @session_start();
if(isset($_SESSION['uname']) && $_SESSION['utype']=='user')
{
 include("header.php");
?>

<div id="container" >
    <div id="adminContainer">
    
    <div id="leftSection">
      <?php
      include("userMenu.php")
      
      
      ?>
    </div>

    <div id="rightSection">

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

