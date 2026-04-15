<?php
$marks = $_POST["marks"];
$total = array_sum($marks);
$per = $total / count($marks);

if ($per >= 90) {
    $grade = "A+";
} elseif ($per >= 80) {
    $grade = "A";
} elseif ($per >= 70) {
    $grade = "B";
} elseif ($per >= 60) {
    $grade = "C";
} elseif ($per >= 50) {
    $grade = "D";
} else {
    $grade = "Fail";
}

echo "Your total subject marks is: " . $total . "<br>";
echo "Your percentage is: " . $per . "%" . "<br>";
echo "Your grade is: " . $grade;
?>