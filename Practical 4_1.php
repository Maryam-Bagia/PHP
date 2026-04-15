<?php
	$car = $_POST["car"];
	
    if($car == "Safari" || $car == "Tiago" || $car == "Nexon" || $car == "Tigor"){
        echo "Your car company is TATA.";
    }
    else if($car == "XUV 700" || $car == "Bolero" || $car == "XUV 9e" || $car == "Thar"){
        echo "Your car company is Mahindra.";
    }
    else if($car == "i20" || $car == "Verna" || $car == "Venus" || $car == "Creta"){
        echo "Your car company is Hyundai";
    }
    else if($car == "Swift" || $car == "Alto" || $car == "Baleno" || $car == "Brezza vxi"){
        echo "Your car company is Suzuki";
    }
    else{
        echo "Enter valid car name.";
    }
?>