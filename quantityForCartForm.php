<?php @session_start();
if(isset($_SESSION['uname']))
{
 include("header.php");
?>

<div id="container" >
&nbsp;<div></div>&nbsp;
   <div id="loginForm">
 
   <form action="insertCart.php" method="get">
    
   <label for="">Enter Product Quantity:</label>
        <input type="text" name="txtQuantity">


        <div id="buttonGrp2">
            <input type="submit" value="OK">
            <input type="reset" value="Cancel">

        </div>
      
   </form>
    



    &nbsp;<div></div>&nbsp;

   </div>

</div>

  

<?php
 include("footer.php");
}
else{
  header("location:index.php");
}
?>