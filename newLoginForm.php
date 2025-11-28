<?php
 include("header.php");
?>

<div id="container" >
&nbsp;<div></div>&nbsp;
   <div id="loginForm">
   <?php 
      if(isset($_REQUEST['regmsg']))
      {
      echo("<div id='respond2'>");
      if($_REQUEST["regmsg"]==1){
        echo("Invalid UserName");
      }
      else if($_REQUEST["regmsg"]==2){
        echo("Invalid Password");
      }
      echo("</div>");

      }
    ?>
   <form action="newCheckLogin.php" method="get">
    
   <label for="">Enter Your User Name</label>
        <input type="text" name="txtUserName">
        <label for="">Enter Your Password</label>
        <input type="password" name="txtPassword">

        <div id="buttonGrp2">
            <input type="submit" value="Login">
            <input type="reset" value="Cancel">

        </div>
      
   </form>
    



    &nbsp;<div></div>&nbsp;

   </div>

</div>

  

<?php
 include("footer.php");
?>