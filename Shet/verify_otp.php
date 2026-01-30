<?php
session_start();
if (isset($_POST['verify'])) {
    if ($_POST['user_otp'] == $_SESSION['current_otp']) {
        // OTP matches! Save to Database logic goes here
        echo "<script>alert('Booking Confirmed!'); window.location.href='profile.php';</script>";
    } else {
        echo "<script>alert('Invalid OTP. Please check your email again.');</script>";
    }
}
?>

<div class="content-wrapper">
    <h2>Enter OTP Code</h2>
    <p>We sent a 6-digit code to your email.</p>
    <form method="POST">
        <input type="text" name="user_otp" placeholder="000000" required maxlength="6" style="font-size: 20px; text-align: center;">
        <button type="submit" name="verify">Verify & Confirm Booking</button>
    </form>
</div>