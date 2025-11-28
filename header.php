<?php @session_start(); ?>

<html>
    <head>

    <link rel="stylesheet" href="/vish-mart/css/style.css" type="text/css">

    </head>
    <body>
        <div id="main">
    
        <div id="header">
         
        <div id="leftLogo">
          <img src="/vish-mart/images/vlogo.jpg" alt="">
        </div>
        <div id="cTitle">
            <h1><a href="index.php">Vish-mart</a></h1>
            <h3>Bringing the Best to Your Doorstep.</h3>

            <?php
            if(isset($_SESSION["uname"])){
                $usr=$_SESSION["uname"];
                include("connectdb.php");
                $rsCart=mysqli_query($con,"select count(*) as cnt from cart_info where create_by='$usr'");
                $row=mysqli_fetch_array($rsCart);

                echo("<div id='loginMsg'>");
                echo("<div id='txt'>");
                echo("Welcome ".$usr.",");
                echo("<a href='logout.php'>Logout</a>");
                echo("</div>");
                echo("&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;");
                echo("<div id='icon'>");
                echo("<a href='displayCart.php'>");
                echo("<img src='./images/trolley.png' >");

                echo("<div id='count'>");
                echo($row[0]);
                echo("</div>");
               
                
                
                echo("</a>");
                echo("</div>");
                echo("</div>");

            }
            
            
            ?>

        </div>
        <div id="rightLogo">
        <img src="/vish-mart/images/cartlogo.jpg" alt="">

            
        </div>


        <div id="sbar">
            <form action="searchResult.php" method="get">
            <input type="text" name="search" placeholder="seach here"> <input type="submit" value="search">
            </form>
            
        </div>
    
        </div>         <!--  End of header -->



