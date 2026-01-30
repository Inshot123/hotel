<?php
session_start();
require 'db.php';
date_default_timezone_set('Asia/Manila');

if (!isset($_GET['id'])) { header("Location: profile.php"); exit(); }

$id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// Fetch existing details
$query = "SELECT * FROM bookings WHERE id = '$id' AND user_id = '$user_id'";
$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);

if (!$data) { echo "Booking not found."; exit(); }
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Change Booking - Hotel De Cebu</title>
</head>
<body>
    <?php include 'navbar.php'; ?>
    <div class="content-wrapper">
        <h2>Change Your Reservation</h2>
        <form action="update_booking.php" method="POST">
            <input type="hidden" name="booking_id" value="<?php echo $id; ?>">
            
            <label>Change Room Type:</label>
            <select name="room_type" style="width:100%; padding:10px; margin-bottom:15px;">
                <option <?php if($data['room_type'] == 'Standard') echo 'selected'; ?>>Standard</option>
                <option <?php if($data['room_type'] == 'Deluxe') echo 'selected'; ?>>Deluxe</option>
                <option <?php if($data['room_type'] == 'Suite') echo 'selected'; ?>>Suite</option>
            </select>

            <label>New Check-in:</label>
            <input type="datetime-local" name="check_in" value="<?php echo date('Y-m-d\TH:i', strtotime($data['check_in'])); ?>" required style="width:100%; padding:10px; margin-bottom:15px;">

            <label>New Check-out:</label>
            <input type="datetime-local" name="check_out" value="<?php echo date('Y-m-d\TH:i', strtotime($data['check_out'])); ?>" required style="width:100%; padding:10px; margin-bottom:15px;">

            <button type="submit" class="select-btn" style="background:#3498db; color:white; border:none; width:100%;">Update My Booking</button>
        </form>
    </div>
</body>
</html>