<?php @session_start();
if(isset($_SESSION['uname']))
{
 include("header.php");
?>

<div id="container" >
    <div id="adminContainer">
    
    <div id="leftSection">
      <?php
       if($_SESSION['utype']=='user'){
        include('userMenu.php');
      }else{
       include('adminMenu.php');
      }
      
      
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
 <?php
 $usr=$_SESSION['uname'];
 include("connectdb.php");
  $rsNews=mysqli_query($con,"select * from news_info ");
  $row=mysqli_fetch_array($rsNews);

 ?>

  <form action="insertMessage.php" method="post" enctype="multipart/form-data">

  <label for="">News Headline:</label>
  <input type="text" value="<?=$row["news_headline"]?>" disabled style="color:black;">

  

 

  <label for="">Description</label>
  <textarea name="message" rows="8" disabled style="color:black;"><?=$row['news_description']?></textarea>


  <label for="">Published Date</label>
  <input type="text" value="<?=$row["news_date"]?>" disabled style="color:black;">

  <label for="">Published by </label>
  <input type="text" value="<?=$row["create_by"]?>" disabled style="color:black;">

 



  

  
 
  


 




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














