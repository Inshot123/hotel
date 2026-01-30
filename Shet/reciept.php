<?php
session_start();
require 'db.php';
$id = $_GET['id'];
$query = "SELECT bookings.*, users.firstname, users.lastname FROM bookings JOIN users ON bookings.user_id = users.id WHERE bookings.id = '$id'";
$res = mysqli_query($conn, $query);
$b = mysqli_fetch_assoc($res);
?>
<!DOCTYPE html>
<html>
<head><title>Receipt - Hotel De Cebu</title></head>
<body onload="window.print()" style="font-family: Arial; padding: 50px;">
    <div style="border: 2px solid #000; padding: 30px; width: 500px; margin: auto;">
        <h1 style="text-align:center;">HOTEL DE CEBU</h1>
        <p><strong>Guest:</strong> <?php echo $b['firstname'] . " " . $b['lastname']; ?></p>
        <p><strong>Room:</strong> <?php echo $b['room_type']; ?></p>
        <p><strong>Check-in:</strong> <?php echo $b['check_in']; ?></p>
        <p><strong>Check-out:</strong> <?php echo $b['check_out']; ?></p>
        <p><strong>Method:</strong> <?php echo $b['payment_method']; ?></p>
        <hr>
        <h3 style="text-align:center;">PAID - THANK YOU</h3>
    </div>
</body>
</html>