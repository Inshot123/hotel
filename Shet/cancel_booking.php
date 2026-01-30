<?php
session_start();
require 'db.php';

// Security: Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

if (isset($_GET['id'])) {
    $booking_id = $_GET['id'];
    $user_id = $_SESSION['user_id'];

    // Delete the booking only if it belongs to the logged-in user
    $sql = "DELETE FROM bookings WHERE id = '$booking_id' AND user_id = '$user_id'";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Reservation cancelled successfully.'); window.location.href='profile.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>