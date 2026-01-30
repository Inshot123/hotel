<?php
session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['booking_id'];
    $room = $_POST['room_type'];
    $in = $_POST['check_in'];
    $out = $_POST['check_out'];

    $sql = "UPDATE bookings SET room_type='$room', check_in='$in', check_out='$out' WHERE id='$id'";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Booking updated successfully!'); window.location.href='profile.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>