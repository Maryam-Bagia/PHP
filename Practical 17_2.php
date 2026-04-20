<?php

    $uname = $_POST['username'];
    $pwd = $_POST['password'];

    if($uname == "arisu" && $pwd == "ryohei@risu"){
        setcookie('USERNAME',$uname);
        header("location: cookie3.php");
    }
    else{
        echo "Wrong Combination of Username & Password";
    }
?>