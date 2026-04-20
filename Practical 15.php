<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';

$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'your-email@gmail.com';
    $mail->Password = 'your-app-password';
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;

    $mail->setFrom('your-email@gmail.com', 'Test');
    $mail->addAddress('receiver@gmail.com');

    $mail->isHTML(true);
    $mail->Subject = 'Test Mail';
    $mail->Body = '<h2>Working 🎉</h2>';
    $mail->AltBody = 'Working';

    $mail->send();
    echo "✅ Email sent!";
} catch (Exception $e) {
    echo "❌ Error: {$mail->ErrorInfo}";
}
?>

