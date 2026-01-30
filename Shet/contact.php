<?php
session_start();
// Security: Redirect to login if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title>Contact Us - Hotel De Cebu</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .contact-container {
            max-width: 800px;
            margin: 50px auto;
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            text-align: center;
        }
        .contact-info { margin-bottom: 30px; }
        .contact-info p { font-size: 1.1rem; color: #555; margin: 10px 0; }
        
        .social-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }
        .social-item {
            padding: 20px;
            border-radius: 10px;
            background: #f8f9fa;
            transition: 0.3s;
            text-decoration: none;
            color: #333;
        }
        .social-item:hover {
            transform: translateY(-5px);
            background: #3498db;
            color: white;
        }
        .social-item i { font-size: 2.5rem; margin-bottom: 10px; display: block; }
        
        /* Brand Colors on Hover */
        .fb:hover { background: #1877F2 !important; }
        .ig:hover { background: #E4405F !important; }
        .tk:hover { background: #000000 !important; }
        .gm:hover { background: #DB4437 !important; }
    </style>
</head>
<body>

    <?php include 'navbar.php'; ?>

    <div class="contact-container">
        <h1>Connect With Us</h1>
        <p>We are available 24/7 to assist you with your luxury stay.</p>
        <hr>

        <div class="contact-info">
            <p><i class="fas fa-phone"></i> +63 912 345 6789</p>
            <p><i class="fas fa-envelope"></i> official@hoteldecebu.com</p>
        </div>

        <div class="social-grid">
            <a href="https://facebook.com/yourpage" target="_blank" class="social-item fb">
                <i class="fab fa-facebook"></i>
                <span>Facebook</span>
            </a>
            <a href="https://instagram.com/yourpage" target="_blank" class="social-item ig">
                <i class="fab fa-instagram"></i>
                <span>Instagram</span>
            </a>
            <a href="https://tiktok.com/@yourpage" target="_blank" class="social-item tk">
                <i class="fab fa-tiktok"></i>
                <span>TikTok</span>
            </a>
            <a href="mailto:official@hoteldecebu.com" class="social-item gm">
                <i class="fas fa-envelope"></i>
                <span>Gmail</span>
            </a>
        </div>
    </div>

</body>
</html>