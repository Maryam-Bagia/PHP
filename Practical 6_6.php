<?php
	function swap(&$a , &$b){
		$temp = $a;
		$a = $b;
		$b = $temp;
	}

	$a = 6;
 	$b = 7;
	echo "value of a before swapping :" .$a;
	echo "<br>";
	echo "value of b before swapping :" .$b;
	echo "<br>";
	echo "<br>";
	swap($a, $b);
	echo "value of a after swapping :" .$a;
	echo "<br>";
	echo "value of b after swapping :" .$b; 
?>