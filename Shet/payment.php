<?php
session_start();
date_default_timezone_set('Asia/Manila'); // Set to Philippine Time
$current_time = date('Y-m-d\TH:i'); // Current time for "min" attribute

$room_type = $_POST['room_type'] ?? 'N/A';
$price = $_POST['price'] ?? '0';
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Payment - Hotel De Cebu</title>
</head>
<body>

<div class="container">
    <h2>Booking Details</h2>
    <p>Selected: <strong><?php echo $room_type; ?></strong></p>

    <form action="send_otp.php" method="POST">
        <input type="hidden" name="room_type" value="<?php echo $room_type; ?>">
        
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="number" name="phone" placeholder="Phone (11 digits)" oninput="if(this.value.length > 11) this.value = this.value.slice(0,11)" required>
        
        <label>Check-in (PST):</label>
        <input type="datetime-local" name="checkin" min="<?php echo $current_time; ?>" required>
        
        <label>Check-out (PST):</label>
        <input type="datetime-local" name="checkout" required>

        <p>Payment Method:</p>
        <div style="display: flex; gap: 20px; margin-bottom: 20px;">
            <label><input type="radio" name="payment_method" value="GCash" required> GCash</label>
            <label><input type="radio" name="payment_method" value="PayPal"> PayPal</label>
        </div>

        <button type="submit">Proceed & Send OTP</button>
    </form>
</div>

</body>
</html>