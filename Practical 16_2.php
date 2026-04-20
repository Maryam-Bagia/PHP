<?php

    session_start();

    $uname = $_POST['username'];
    $pwd = $_POST['password'];

    if($uname == "arisu" && $pwd == "ryohei@risu"){
        $_SESSION['ss_username'] = $uname;
        header("location: session3.php");
    }
    else{
        echo "Wrong Combination of Username & Password";
    }
?>