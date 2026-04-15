<?php
    echo "Associative Array:";
    echo "<br>";
    $universal = array("Chai"=>"Biscuit","Black"=>"White","Virat"=>"Anushka","Moon"=>"Stars","Table"=>"Chair");
    
    echo "Accessing using foreach:";
    echo "<br>";
    foreach($universal as $key=>$value){
        echo $key ."=>" . $value ."<br>";
    }   
?>