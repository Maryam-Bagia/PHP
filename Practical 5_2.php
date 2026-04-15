<?php
    $num = $_POST["number"];
    $i = 1;

    while($i <= 10){
        echo "$num x $i =".($num*$i)."<br>";
        $i = $i + 1;
    }
?>