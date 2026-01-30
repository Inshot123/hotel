<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="style.css">
    <title>Available Rooms - Hotel De Cebu</title>
</head>
<body>

<?php include 'navbar.php'; ?>
<div class="search-container" style="text-align: center; padding: 20px;">
    <input type="text" id="roomSearch" placeholder="Search for room names (e.g. Deluxe)..." 
           style="width: 40%; padding: 12px; border-radius: 25px; border: 1px solid #ddd;">
    
    <select id="priceFilter" style="padding: 12px; border-radius: 25px; border: 1px solid #ddd; margin-left: 10px;">
        <option value="all">All Prices</option>
        <option value="2000">Under ₱2,000</option>
        <option value="5000">Under ₱5,000</option>
    </select>
</div>

<div class="room-grid">
    <div class="room-card" data-name="Standard Single" data-price="1500">
        </div>
    <div class="room-card" data-name="Deluxe Family" data-price="3500">
        </div>
    <div class="room-card" data-name="Presidential Suite" data-price="7500">
        </div>
</div>

<div class="rooms-section">
    <h1 class="section-title">Select Your Luxury Stay</h1>
    
    <div class="room-grid">
        <div class="room-card">
            <div class="room-image">
                <img src="imag.3.jpeg" alt="Standard Room">
                <span class="price-tag">₱1,500/night</span>
            </div>
            <div class="room-info">
                <h3>Standard Single</h3>
                <p class="size">Size: 22sqm</p>
                <div class="stars">★★★★★ <span class="review-count">(4.8/5)</span></div>
                <a href="room_details.php?type=Standard&price=1500" class="select-btn">View Details</a>
            </div>
        </div>

        <div class="room-card">
            <div class="room-image">
                <img src="imag.2.jpeg" alt="Deluxe Room">
                <span class="price-tag">₱3,500/night</span>
            </div>
            <div class="room-info">
                <h3>Deluxe Family</h3>
                <p class="size">Size: 45sqm</p>
                <div class="stars">★★★★★ <span class="review-count">(4.9/5)</span></div>
                <a href="room_details.php?type=Deluxe&price=3500" class="select-btn">View Details</a>
            </div>
        </div>

        <div class="room-card">
            <div class="room-image">
                <img src="imag.1.jpeg" alt="Suite">
                <span class="price-tag">₱7,500/night</span>
            </div>
            <div class="room-info">
                <h3>Presidential Suite</h3>
                <p class="size">Size: 85sqm</p>
                <div class="stars">★★★★★ <span class="review-count">(5.0/5)</span></div>
                <a href="room_details.php?type=Suite&price=7500" class="select-btn">View Details</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>
<script>
    const searchInput = document.getElementById('roomSearch');
    const priceFilter = document.getElementById('priceFilter');
    const roomCards = document.querySelectorAll('.room-card');

    function filterRooms() {
        const searchText = searchInput.value.toLowerCase();
        const maxPrice = priceFilter.value;

        roomCards.forEach(card => {
            const name = card.getAttribute('data-name').toLowerCase();
            const price = parseInt(card.getAttribute('data-price'));
            
            // Check if name matches AND price matches
            const nameMatch = name.includes(searchText);
            const priceMatch = (maxPrice === 'all' || price <= parseInt(maxPrice));

            if (nameMatch && priceMatch) {
                card.style.display = "block";
            } else {
                card.style.display = "none";
            }
        });
    }

    searchInput.addEventListener('input', filterRooms);
    priceFilter.addEventListener('change', filterRooms);
</script>
