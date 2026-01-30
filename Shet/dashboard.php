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
    <style>
        body { font-family: 'Segoe UI', sans-serif; margin: 0; background: #f4f7f6; }
        nav { 
            background: white; padding: 15px 5%; display: flex; 
            justify-content: space-between; align-items: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .logo img { height: 50px; }
        .nav-links { list-style: none; display: flex; gap: 25px; margin: 0; }
        .nav-links a { text-decoration: none; color: #333; font-weight: 600; transition: 0.3s; }
        .nav-links a:hover { color: #3498db; }
        .content { padding: 50px; text-align: center; }
    </style>
</head>
<script>
    let currentSlide = 0;
    const slides = document.querySelectorAll('.slide');

    function nextSlide() {
        slides[currentSlide].classList.remove('active');
        currentSlide = (currentSlide + 1) % slides.length;
        slides[currentSlide].classList.add('active');
    }
    setInterval(nextSlide, 5000);
</script>
<body>
    

<nav>
    <div class="logo">
        <img src="hotel-logo.png" alt="Hotel Logo">
    </div>
    <ul class="nav-links">
        <li><a href="rooms.php">Rooms</a></li>
        <li><a href="about.php">About Us</a></li>
        <li><a href="contact.php">Contact Us</a></li>
        <li><a href="profile.php">Profile</a></li>
        <li><a href="logout.php" style="color: #e74c3c;">Logout</a></li>
    </ul>
</nav>

<div class="slider-container">
    <div class="slider">
        <div class="slide active" style="background-image: url('images/hotel-1.jpg');">
            <div class="slide-content">
                <h1>Welcome to Hotel De Cebu</h1>
                <p>Experience Luxury in the Heart of the Queen City.</p>
                <a href="rooms.php" class="btn-slider">Book a Room</a>
            </div>
        </div>
        <div class="slide" style="background-image: url('images/hotel-2.jpg');">
            <div class="slide-content">
                <h1>World-Class Amenities</h1>
                <p>Relax by our infinity pool overlooking the city.</p>
                <a href="about.php" class="btn-slider">Explore More</a>
            </div>
        </div>
        <div class="slide" style="background-image: url('images/hotel-3.jpg');">
            <div class="slide-content">
                <h1>Fine Dining Experience</h1>
                <p>Taste the best local and international cuisines.</p>
            </div>
        </div>
    </div>
</div>

</body>
</html>
