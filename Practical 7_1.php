<?php
    echo "Indexed Array:";
    echo "<br>";
    $dept = array("DCE","DIT","DECE","DTD","DAA","DICT","DEE","DCivil");

    echo "Accessing values using echo.";
    echo "<br>";
    echo $dept[0]."<br>";
    echo $dept[6]."<br>";
    echo $dept[3]."<br>";

    echo "Accessing values using for loop.";
    echo "<br>";
    for($i=0 ; $i<count($dept) ; $i++){
        echo $dept[$i]."<br>";
    }

    echo "Accessing values using foreach loop.";
    echo "<br>";
    foreach($dept as $value){
        echo $value."<br>";
    }
?>