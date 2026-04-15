<?php
$num1 = $_POST["num1"];
$num2 = $_POST["num2"];
$op = $_POST["operator"];

if ($op == "+") {
    $result = $num1 + $num2;
}
else if ($op == "-") {
    $result = $num1 - $num2;
}
else if ($op == "*") {
    $result = $num1 * $num2;
}
else if ($op == "/") {
    if ($num2 != 0) {
        $result = $num1 / $num2;
    } else {
        $result = "Cannot divide by zero";
    }
}

echo "Result = " . $result;
?>

