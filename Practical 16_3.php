<?php

    session_start();

    if(isset($_SESSION['ss_username'])){
        echo "Welcome ".$_SESSION['ss_username'];
    }
    else{
        header("location: session1.php");
    }
?>

<html>
    <head>
        <title>Document</title>
    </head>
    <body>
        <form action="session4.php" method="post">
            <input type="submit" value="Logout">
        </form>
    </body>
</html>