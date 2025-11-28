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
    <div id="tableContainer">
               <h1>News Information</h1>
               <hr>
   <table border="1">
    <tr>
    <th>S.NO</th> <th>News Headline</th>
     <th>Status</th> 
    </tr>
         
    <?php
      
      $usr=$_SESSION['uname'];
      include("connectdb.php");
      $usr=$_SESSION["uname"];
      $rsCart=mysqli_query($con,"select * from news_info ");
      $total=0;
      $cnt=0;

      while($row=mysqli_fetch_array($rsCart)){
        $id=$row["news_id"];
       $cnt=$cnt+1;

        echo("<tr>");

       echo("<td>");
       echo("$cnt");
       echo("</td>");
       
       echo("<td>");
       echo("<a href='newsDetails.php'>".$row["news_headline"]."</a>");
       echo("</td>");

      
     

      
       echo("<td>");
       echo("<a href='deleteNews.php?deleteid=$id'>Delete</a>");
       echo("</td>");



      

      
 
       
       

echo("</tr>");

}




    ?>
   </table>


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

