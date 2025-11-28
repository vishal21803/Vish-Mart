<?php 
 include("header.php");
?>

<div id="container" >
  <div id="myForm">
    <?php
    if(isset($_REQUEST["regmsg"])){
      echo("<div id=respond>");
      
      if($_REQUEST["regmsg"]==1){
   
    echo("Your Information is Stored in our Database.");
      }
    echo("</div>");
      
    }
    
    ?>


  <form action="insertCustomer.php" method="get">
 
  <label for="">Enter Your Name:</label>
  <input type="text" name="txtName" id="">

  <label for="">Enter Your Email:  <span style="color:red;" id="error" ></span></label>
  <input type="text" name="txtEmail" id="txtEmail" onchange="checkEmail();">

  <label for="">Enter Your Mobile Number:</label>
  <input type="text" name="txtMobile" id="">

  <label for="">Enter Your Address:</label>
  <textarea name="txtAddress" id="" rows="5"></textarea>

  
  <label for="">Enter Your UserName:</label>
  <input type="text" name="txtUserName" id="">

  <label for="">Enter Your Password:</label>
  <input type="password" name="txtPass" id="">


  <div id="buttonGrp">
  <input type="submit" value="OK">
  <input type="reset" value="Cancel">

  </div>




  </form>


  </div>

</div>

  

<?php
 include("footer.php");
?>

<script>
  function checkEmail(){
    var dt=document.getElementById("txtEmail").value;

    var xml=new XMLHttpRequest();
    xml.onreadystatechange=function(){
      if(xml.readyState==4 && xml.status==200){
        document.getElementById("error").innerHTML=xml.responseText;
      }
    }


    xml.open("get","checkRegEmail.php?em="+dt,true);
    xml.send();
  }
</script>