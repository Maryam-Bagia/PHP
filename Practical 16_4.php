<?php

    session_start();

    unset($_SESSION['ss_username']);
    header("location: session1.php");
?>