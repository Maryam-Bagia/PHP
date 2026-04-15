<?php
$array1 = array(2,7,10,44,32,24);
echo "Accessing using print_r function:<br>";
print_r($array1);

echo "<br><br>Total elements of array: ";
echo count($array1);

echo "<br>Sum of array: ";
echo array_sum($array1);

echo "<br><br>Sorted array (ascending order):<br>";
sort($array1);
print_r($array1);

echo "<br><br>Sorted array (descending order):<br>";
rsort($array1);
print_r($array1);

echo "<br><br>Pushing value at the end:<br>";
array_push($array1, 67);
print_r($array1);

echo "<br><br>Removing last element (pop):<br>";
array_pop($array1);
print_r($array1);

echo "<br><br>Searching in array:<br>";
if(in_array(44, $array1))
{
    echo "Your given number is found in the array list";
}
else
{
    echo "Number not found";
}
?>