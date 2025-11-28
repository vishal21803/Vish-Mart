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
         $rs=mysqli_query($con,"select count(*) as cnt from customer_info");
        $row=mysqli_fetch_array($rs);
        
        $totalRec=$row[0];
        $noOfRecordPerPage=6;
        $noOfPages=ceil($totalRec/$noOfRecordPerPage);
        
        echo("<div id='paging'>");
        for($i=1;$i<=$noOfPages;$i++){
            echo("<a href='customerListForAdmin.php?pgno=$i'>".$i."</a>");
        }
        echo("</div>");
        
        if(isset($_REQUEST["pgno"])){
        $start=($_REQUEST["pgno"]-1)*$noOfRecordPerPage;
        }else{
            $start=0;
        }
         displayTable("select cust_name,cust_email,cust_mobile,cust_address from customer_info",$start);
        
        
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

