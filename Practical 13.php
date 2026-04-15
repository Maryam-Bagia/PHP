<?php
    if($_SERVER["REQUEST_METHOD"]=="POST"){
        $enroll = $_POST['enroll'];
        $name = $_POST['name'];
        $email = $_POST['email'];
        $feedback = $_POST['feedback'];

        $data = "Enrollment: ".$enroll."| Name: ".$name."| Email: ".$email." | Feedback:".$feedback."\n";

        $file = "feedback.txt";

        file_put_contents($file, $data, FILE_APPEND);

        echo "<h3>Thank you for feedback!</h3>";
    }
?>