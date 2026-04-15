<?php
    $str = $_POST["str"];
    echo "<b>Length:</b> " . strlen($str) . "<br>";
    echo "<b>Word Count:</b> " . str_word_count($str) . "<br>";
    echo "<b>Reverse:</b> " . strrev($str) . "<br>";
    echo "<b>Position of 'World':</b> " . strpos($str, "World") . "<br>";
    echo "<b>Replace Magic with 6~7:</b> " . str_replace("Magic","6~7",$str) . "<br>";
    echo "<b>Lowercase:</b> " . strtolower($str) . "<br>";
    echo "<b>Uppercase:</b> " . strtoupper($str) . "<br>";
    echo "<b>Trimmed String:</b> " . trim($str) . "<br>";
    echo "<b>Substring from index 6:</b> " . substr($str,6) . "<br>";
    echo "<b>Compare with Hello:</b> " . strcmp($str,"Hello") . "<br>";
?>