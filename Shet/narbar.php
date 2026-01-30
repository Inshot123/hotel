<nav class="main-nav">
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

<style>
    .main-nav { 
        background: white; 
        padding: 15px 5%; 
        display: flex; 
        justify-content: space-between; 
        align-items: center;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    .logo img { height: 50px; }
    .nav-links { list-style: none; display: flex; gap: 25px; margin: 0; }
    .nav-links a { text-decoration: none; color: #333; font-weight: 600; transition: 0.3s; }
    .nav-links a:hover { color: #3498db; }
</style>