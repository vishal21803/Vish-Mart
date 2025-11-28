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
   
    echo("News has been created.");
      }
    echo("</div>");
      
    }
    
    ?>


  <form action="insertNews.php" method="get" >

  

  <label for="">Enter News Headline</label>
  <input type="text" name="txthline" >


  <label for="">Enter News Description</label>
  <textarea name="txtdesc" rows="14" ></textarea>
  

  
 
  


  <div id="buttonGrp">
  <input type="submit" value="Submit"  class="news">
  <input type="reset" value="Cancel" class="news">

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














