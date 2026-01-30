<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="style.css">
    <title>About Us - Hotel De Cebu</title>
    <style>
        .about-section { max-width: 1000px; margin: 50px auto; padding: 20px; text-align: center; }
        .goal-box { background: #fff; padding: 30px; border-radius: 10px; border-left: 5px solid #3498db; margin-bottom: 40px; }
        .gallery-preview { display: flex; gap: 10px; justify-content: center; flex-wrap: wrap; }
        .gallery-preview img { width: 300px; height: 200px; object-fit: cover; border-radius: 8px; }
    </style>
</head>

<body>
    
    <?php include 'navbar.php'; ?>
    <div class="about-section">
        <h1>Our Story & Goals</h1>
        <div class="goal-box">
            <h3>Our Mission</h3>
            <p>To provide travelers in Cebu with an unforgettable experience of luxury, comfort, and local hospitality. Our goal is to make every stay a "home away from home."</p>
        </div>
        
        <h2>Gallery Highlights</h2>
        <div class="gallery-preview">
            <img src="images/standard.jpg" alt="Standard">
            <img src="images/deluxe.jpg" alt="Deluxe">
            <img src="images/suite.jpg" alt="Suite">
        </div>
    </div>
</body>
</html>