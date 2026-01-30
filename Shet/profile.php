<?php
session_start();
require 'db.php';
if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit(); }

$user_id = $_SESSION['user_id'];
$query = "SELECT * FROM bookings WHERE user_id = '$user_id' ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>My Profile - Hotel De Cebu</title>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="content-wrapper">
        <h2>My Reservations</h2>
        <p>Welcome back, <?php echo $_SESSION['user_name']; ?>! Here are your current bookings.</p>
        
        <table style="width:100%; border-collapse: collapse; margin-top: 20px;">
            <thead>
                <tr style="background: #3498db; color: white;">
                    <th style="padding: 12px; border: 1px solid #ddd;">Room Type</th>
                    <th style="padding: 12px; border: 1px solid #ddd;">Check-in</th>
                    <th style="padding: 12px; border: 1px solid #ddd;">Check-out</th>
                    <th style="padding: 12px; border: 1px solid #ddd;">Payment</th>
                    <th style="padding: 12px; border: 1px solid #ddd;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                <tr style="background: white; text-align: center;">
                    <td style="padding: 12px; border: 1px solid #ddd;"><?php echo $row['room_type']; ?></td>
                    <td style="padding: 12px; border: 1px solid #ddd;"><?php echo $row['check_in']; ?></td>
                    <td style="padding: 12px; border: 1px solid #ddd;"><?php echo $row['check_out']; ?></td>
                    <td style="padding: 12px; border: 1px solid #ddd;"><?php echo $row['payment_method']; ?></td>
                    <td style="padding: 12px; border: 1px solid #ddd;">
                        <a href="cancel_booking.php?id=<?php echo $row['id']; ?>" 
                           onclick="return confirm('Are you sure you want to cancel this booking?')" 
                           style="color: #e74c3c; font-weight: bold; text-decoration: none;">Cancel</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
<td style="padding: 12px; border: 1px solid #ddd;">
    <a href="edit_booking.php?id=<?php echo $row['id']; ?>" 
       style="color: #3498db; font-weight: bold; text-decoration: none; margin-right: 10px;">Edit</a>
    |
    <a href="cancel_booking.php?id=<?php echo $row['id']; ?>" 
       onclick="return confirm('Are you sure?')" 
       style="color: #e74c3c; font-weight: bold; text-decoration: none; margin-left: 10px;">Cancel</a>
</td>