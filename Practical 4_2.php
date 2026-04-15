<?php
    $maths = $_POST["maths"];
    $chem = $_POST["chem"];
    $phy = $_POST["phy"];
    $eng = $_POST["eng"];

    $sum = $maths + $chem + $phy + $eng;
    $percentage = ($sum / 400) * 100;

    if($percentage >= 75){
        echo "First class with Distinction.";
    }
    else if($percentage >= 65){
        echo "First class.";
    }
    else if($percentage >= 55){
        echo "Second class.";
    }
    else if($percentage >= 35){
        echo "Pass.";
    }
else{
    echo "Better Luck, Next time.";
}
?>