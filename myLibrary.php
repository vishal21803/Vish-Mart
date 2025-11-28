<?php

include_once("connectdb.php");
   
   function insertTable($sql){
    mysqli_query($GLOBALS["con"],$sql);
   }

   function displayTable($sql,$startingIndex=0){
    $rs=mysqli_query($GLOBALS["con"],$sql);
    if(mysqli_num_rows($rs)>0){
        $cols=mysqli_fetch_fields($rs);
        echo("<div id=tableContainer>");
        echo("<table border='1'>");
        echo("<tr>");
        echo("<th>");
        echo("S.No");
        echo("</th>");
        foreach($cols as $col){
        echo("<th>");
        echo($col->name);
        echo("</th>");
        }
        echo("</tr>");

        $c=$startingIndex;
        while($row=mysqli_fetch_assoc($rs)){
        $c++;
        echo("<tr>");
        echo("<td>");
        echo($c);
        echo("</td>");
        foreach($row as $val){
        echo("<td>");
        echo($val);
        echo("</td>");
        }
        echo("</tr>");

        }

        echo("</table>");

        echo("</div>");
    }
    else{
        echo("<h3>Record Not Found</h3>");
    }
   }








?>