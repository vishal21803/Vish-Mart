<?php
 include("header.php");
?>

<div id="container" >
<div id="loginForm">
     <?php
      if(isset($_REQUEST["regmsg"])){
        echo("<div id=respond2>");
        
        if($_REQUEST["regmsg"]==1){
     
           echo("Invalid UserName");
        }
          
        if($_REQUEST["regmsg"]==2){
     
            echo("Invalid Password");
        }
      echo("</div>");
        
      }
     
     ?>

    <form action="checkLogin.php" method="get">
  <label for="">Enter Your UserName</label>
  <input type="text" name="userName">
  <label for="">Enter Your Password</label>
  <input type="password" name="passWord">

  <div id="lbuttonGrp">
  <input type="submit" value="OK">
  <input type="reset" value="Cancel">

  </div>

  </form>
</div>

</div>

  

<?php
 include("footer.php");
?>