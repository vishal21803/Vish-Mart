<?php @session_start();

 include("header.php");
?>

<div id="container" >
    <div id="adminContainer">
    

    <div id="rightSection">
    <div id="tableContainer">
               <h1>Orders History</h1>
               <hr>
   <table border="1">
    <tr>
    <th>S.NO</th> <th>News Headline</th>
    </tr>
         
    <?php
      
      include("myLibrary.php");
      $rs=mysqli_query($con,"select count(*) as cnt from news_info");
      $row=mysqli_fetch_array($rs);
      
      $totalRec=$row[0];
      $noOfRecordPerPage=5;
      $noOfPages=ceil($totalRec/$noOfRecordPerPage);
      
      echo("<div id='paging'>");
      for($i=1;$i<=$noOfPages;$i++){
          echo("<a href='newsInfo.php?pgno=$i'>".$i."</a>");
      }
      echo("</div>");
      
      if(isset($_REQUEST["pgno"])){
      $start=($_REQUEST["pgno"]-1)*$noOfRecordPerPage;
      }else{
          $start=0;
      }
      displayTable("select news_headline,news_description from news_info",$start);
      



    ?>
   </table>


 </div>


    </div>
    
</div>
 

</div>

  

<?php
 include("footer.php");

 
?>

