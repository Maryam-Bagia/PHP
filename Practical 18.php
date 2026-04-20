<?php

// Custom Exception Class
class DivideByZeroException extends Exception {}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    try {
        $num1 = $_POST['num1'];
        $num2 = $_POST['num2'];

        // Check for empty values
        if ($num1 == "" || $num2 == "") {
            throw new Exception("Inputs cannot be empty.");
        }

        // Check for division by zero
        if ($num2 == 0) {
            throw new DivideByZeroException("Cannot divide by zero.");
        }

        // Perform division
        $result = $num1 / $num2;

        echo "<h3>Result: $result</h3>";

    } 
    catch (DivideByZeroException $e) {
        echo "<h3 style='color:red;'>Custom Exception: " . $e->getMessage() . "</h3>";
    } 
    catch (Exception $e) {
        echo "<h3 style='color:orange;'>General Exception: " . $e->getMessage() . "</h3>";
    } 
    finally {
        echo "<p>Execution completed.</p>";
    }
}
?>