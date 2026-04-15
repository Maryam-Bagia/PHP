<?php

    if(isset($_COOKIE['USERNAME'])){
        echo "Welcome ".$_COOKIE['USERNAME'];
    }
    else{
        header("location: cookie1.php");
    }
?>