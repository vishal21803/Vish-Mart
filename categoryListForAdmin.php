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
        <?php
        
         include_once("myLibrary.php");
         $rs=mysqli_query($con,"select count(*) as cnt from category_info");
         $row=mysqli_fetch_array($rs);
         
         $totalRec=$row[0];
         $noOfRecordPerPage=5;
         $noOfPages=ceil($totalRec/$noOfRecordPerPage);
         
         echo("<div id='paging'>");
         for($i=1;$i<=$noOfPages;$i++){
             echo("<a href='categoryListForAdmin.php?pgno=$i'>".$i."</a>");
         }
         echo("</div>");
         
         if(isset($_REQUEST["pgno"])){
         $start=($_REQUEST["pgno"]-1)*$noOfRecordPerPage;
         }else{
             $start=0;
         }

         displayTable("SELECT category_name, category_dname, category_type FROM category_info LIMIT $start, $noOfRecordPerPage",$start);

        

        
        
        ?>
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

