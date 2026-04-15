<?php

echo "<center><h2><u>Submitted Student Information</u></h2></center>";

echo "<b>Full Name:</b> " . $_POST['fullname'] . "<br><br>";
echo "<b>Email:</b> " . $_POST['email'] . "<br><br>";
echo "<b>Mobile:</b> " . $_POST['mobile'] . "<br><br>";
echo "<b>Date of Birth:</b> " . $_POST['dob'] . "<br><br>";
echo "<b>Gender:</b> " . $_POST['gender'] . "<br><br>";

echo "<b>Address:</b> " . $_POST['address'] . "<br><br>";
echo "<b>City:</b> " . $_POST['city'] . "<br><br>";
echo "<b>State:</b> " . $_POST['state'] . "<br><br>";
echo "<b>Pincode:</b> " . $_POST['pincode'] . "<br><br>";

echo "<b>Enrollment Number:</b> " . $_POST['enrollment'] . "<br><br>";
echo "<b>Department:</b> " . $_POST['dept'] . "<br><br>";
echo "<b>Semester:</b> " . $_POST['semester'] . "<br><br>";
echo "<b>Percentage:</b> " . $_POST['percentage'] . "<br><br>";

echo "<b>Preferred Class Time:</b> " . $_POST['classtime'] . "<br><br>";
echo "<b>Favorite Color:</b> " . $_POST['color'] . "<br><br>";

echo "<b>Skills:</b> ";
    foreach ($_POST['skills'] as $skill) {
        echo $skill . " ,";
    }
?>
