<?php
session_start();
// Get data from the URL parameters
$room_type = $_GET['type'] ?? 'Standard';
$room_price = $_GET['price'] ?? '0';

// Simple room descriptions
$descriptions = [
    'Standard' => 'A cozy room perfect for solo travelers or couples.',
    'Deluxe' => 'Spacious room with a beautiful city view and premium amenities.',
    'Suite' => 'Our most luxurious room with a private balcony and bathtub.'
];
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title><?php echo $room_type; ?> Details - Hotel De Cebu</title>
</head>
<body>

<div class="container" style="max-width: 800px;">
    <h2><?php echo $room_type; ?> Details</h2>
    <img src="images/<?php echo strtolower($room_type); ?>.jpg" style="width:100%; border-radius: 10px;">
    
    <div style="margin-top: 20px;">
        <p><?php echo $descriptions[$room_type]; ?></p>
        <p><strong>Rate: ₱<?php echo number_format($room_price); ?> / night</strong></p>
    </div>

    <form action="payment.php" method="POST">
        <input type="hidden" name="room_type" value="<?php echo $room_type; ?>">
        <input type="hidden" name="price" value="<?php echo $room_price; ?>">
        <button type="submit" style="background: #2ecc71;">Reserve This Room</button>
    </form>
</div>

</body>
</html>