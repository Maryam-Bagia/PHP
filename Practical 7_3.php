<?php
    echo "Multi-dimensional Array:";
    echo "<br>";
    $players = array(
        array(45,"Rohit Sharma","Cricket"),
        array(7,"Cristiano Ronaldo","Football"),
        array(23,"LeBron James","Basketball"),
    );
     
    for($i=0 ; $i<3 ; $i++){
        for($j=0 ; $j<3 ; $j++){
            echo $players[$i][$j] . " ";
        }
        echo "<br>";
    }
?>