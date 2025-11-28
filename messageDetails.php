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


  <form action="insertMessage.php" method="post" enctype="multipart/form-data">

  <label for="">Message from:</label>
  <select name="catParent" disabled>
    <option value="0">Choose Sender here</option>
    <?php
    $id=$_REQUEST["mid"];
    include("connectdb.php");

    $rsbox=mysqli_query($con,"select * from message_info where msg_id='$id'");
    $rowbox=mysqli_fetch_array($rsbox);

    if($_SESSION['utype']=='admin'){
       $sql="select * from customer_info where user_type='user' order by cust_name";
    }
    else{
        $sql="select * from customer_info where user_type='admin' order by cust_name";

    }




    $rsCat=mysqli_query($con,$sql);
    while($row=mysqli_fetch_array($rsCat)){
            $cid=$row["cust_username"];
            $cname=$row["cust_name"];
            if($rowbox['msg_sender']==$cid)
                
            
            echo("<option value='$cid' selected>$cname</option>");
            else
                echo("<option value='$cid'>$cname</option>");

            
            
    }
    
    
    ?>
  </select>

  <label for="">Subject</label>
  <input type="text" name="subject" value="<?=$rowbox['msg_subject']?>" >

  <label for="">Attachment: <br>  <?php 
$img=$rowbox["msg_attachment"];
if($img!=null)
{
echo("<a href='.//attachment//$img'><img src='.\\attachment\\pin.png' width='50' height='30' ></a>");
}
        ?></label>
  

  <label for="">Message</label>
  <textarea name="message" rows="8" ><?=$rowbox['message']?></textarea>
  

  
 
  


 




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














