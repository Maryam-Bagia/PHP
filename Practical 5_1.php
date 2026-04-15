<?php
if (isset($_POST["terms"])) {
    $terms = $_POST["terms"];

    $t1 = 0;
    $t2 = 1;

    echo "Fibonacci Series: <br>";

    if ($terms >= 1) {
        echo $t1;
    }
    if ($terms >= 2) {
        echo " , " . $t2;
    }

    for ($i = 3; $i <= $terms; $i++) {
        $nextTerm = $t1 + $t2;
        echo " , " . $nextTerm;

        $t1 = $t2;
        $t2 = $nextTerm;
    }
}
?>
