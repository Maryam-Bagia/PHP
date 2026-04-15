<?php

if($_SERVER["REQUEST_METHOD"]=="POST")
{

$fullname = $_POST['fullname'];
$email = $_POST['email'];
$mobile = $_POST['mobile'];
$password = $_POST['password'];

echo "<center><h2><u>Submitted Student Information</u></h2></center>";

if (preg_match("/^[a-zA-Z ]*$/", $fullname)) {
    echo "<b>Full Name:</b> $fullname <br><br>";
} 
else {
    echo "Invalid Name<br><br>";
}

if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "<b>Email:</b> $email <br><br>";
} 
else {
    echo "Invalid Email<br><br>";
}

if (preg_match("/^[0-9]{10}$/", $mobile)) {
    echo "<b>Mobile:</b> $mobile <br><br>";
} 
else {
    echo "Invalid Mobile Number<br><br>";
}

if (preg_match("/^(?=.*[A-Z])(?=.*[0-9]).{8,}$/", $password)) {
    echo "<span style='color:green;'><b>Strong Password</b></span><br><br>";
} 
else {
    echo "<span style='color:red;'><b>⚠ Weak Password! Password must contain at least 8 characters, one uppercase letter and one number.</b></span><br><br>";
}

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

if(isset($_POST['skills']))
{
    foreach ($_POST['skills'] as $skill) {
        echo $skill . " , ";
    }
}

}
?>