<?php
include("connectdb.php");
$rs=mysqli_query($con,"select count(*) as cnt from foods");
$row=mysqli_fetch_array($rs);

$totalRec=$row[0];
$noOfRecordPerPage=10;
$noOfPages=ceil($totalRec/$noOfRecordPerPage);

for($i=1;$i<=$noOfPages;$i++){
    echo("<a href='paging.php?pgno=$i'>".$i."</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;");
}
if(isset($_REQUEST["pgno"])){
$start=($_REQUEST["pgno"]-1)*$noOfRecordPerPage;
}else{
    $start=0;
}
$rsfood=mysqli_query($con,"select * from foods limit $start,$noOfRecordPerPage ");
echo("<br><br><br><table border='1' width=900px>");
echo("<th>S.no</th><th>Food Name</th><th>Food Price</th><th>Food Category</th>");
while($row=mysqli_fetch_array($rsfood)){
    echo("<tr>");
   
    echo("<td>");
    echo($row["food_id"]);
    echo("</td>");

    echo("<td>");
    echo($row["food_name"]);
    echo("</td>");

    echo("<td>");
    echo($row["food_price"]);
    echo("</td>");

    echo("<td>");
    echo($row["food_category"]);
    echo("</td>");
   
    echo("</tr>");

}

echo("</table>")







?>