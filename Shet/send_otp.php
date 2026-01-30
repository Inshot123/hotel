<?php
session_start();

// Use these exact lines
require 'PHPMailer/Exception.php';
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $userEmail = $_POST['email']; // The email from your payment form
    $otp = rand(100000, 999999);
    $_SESSION['current_otp'] = $otp;
    $_SESSION['temp_booking'] = $_POST;

    $mail = new PHPMailer(true);

    try {
        // 2. Server Settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'Lopezjamesdaniel2@gmail.com'; 
        $mail->Password   = 'cmaf abuj bgtl vyvh'; 
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // 3. Recipients
        $mail->setFrom('your-email@gmail.com', 'Hotel De Cebu');
        $mail->addAddress($userEmail); 

        // 4. Content
        $mail->isHTML(true);
        $mail->Subject = 'Your Booking Verification Code';
        $mail->Body    = "
            <div style='font-family: Arial; border: 1px solid #ddd; padding: 20px;'>
                <h2>Hotel De Cebu Verification</h2>
                <p>Hello, you are almost done with your booking!</p>
                <p>Your OTP code is: <b style='font-size: 24px; color: #3498db;'>$otp</b></p>
                <p>This code will expire in 10 minutes.</p>
            </div>";

        $mail->send();
        header("Location: verify_otp.php"); // Go to verification page
    } catch (Exception $e) {
        echo "<script>alert('Error: Email could not be sent. Mailer Error: {$mail->ErrorInfo}');</script>";
    }
}
?>