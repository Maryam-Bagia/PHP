<?php
	function result($marks = 99){
		if($marks >= 33){
			echo "Congratulations! You've passed exam.";
		}
		else{
			echo "Better Luck, next time. Dear!";
		}
	}

	result();
	echo "<br>";
	result(27);
?>