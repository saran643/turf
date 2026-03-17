<?php
// index.php
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Turf Booking</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .hero {
            background: linear-gradient(rgba(5, 150, 105, 0.8), rgba(0,0,0,0.7)), url('https://images.unsplash.com/photo-1518605368461-1ee02ee1debd?auto=format&fit=crop&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            text-align: center;
            padding: 5rem 2rem;
            border-radius: 1rem;
            margin-bottom: 2rem;
        }
        .hero h1 { font-size: 3rem; margin-bottom: 1rem; }
        .hero p { font-size: 1.25rem; margin-bottom: 2rem; opacity: 0.9; }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="index.php" class="navbar-brand">⚽ Turf Booking</a>
        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <?php if(isLoggedIn()): ?>
                <li><a href="<?= isAdmin() ? 'admin_dashboard.php' : 'dashboard.php' ?>">Dashboard</a></li>
                <li><a href="#" id="logoutBtn" class="btn btn-secondary">Logout</a></li>
            <?php else: ?>
                <li><a href="login.php" class="btn">Login</a></li>
                <li><a href="register.php" class="btn btn-secondary">Register</a></li>
            <?php endif; ?>
        </ul>
    </nav>

    <div class="container">
        <div class="hero">
            <h1>Book Your Game. Anytime, Anywhere.</h1>
            <p>Find the best turfs in your area and book instantly with our secure platform.</p>
            <?php if(!isLoggedIn()): ?>
                <a href="register.php" class="btn" style="font-size: 1.25rem; padding: 1rem 2rem;">Get Started</a>
            <?php else: ?>
                <a href="dashboard.php" class="btn" style="font-size: 1.25rem; padding: 1rem 2rem;">Book a Turf Now</a>
            <?php endif; ?>
        </div>
        
        <h2 style="text-align: center; margin-bottom: 2rem;">Featured Turfs</h2>
        <div class="turf-grid" id="publicTurfGrid">
            <!-- Loaded via AJAX -->
        </div>
    </div>

    <footer>
        <p>&copy; 2026 Turf Booking System</p>
    </footer>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="assets/js/script.js"></script>
    <script>
        $(document).ready(function() {
            // Fetch and display turfs
            $.get('api/turfs.php?action=fetch', function(response) {
                if(response.status === 'success') {
                    const turfs = response.data;
                    let html = '';
                    if (turfs.length === 0) {
                        html = '<p style="text-align:center; grid-column: 1/-1;">No turfs available at the moment.</p>';
                    } else {
                        turfs.forEach(turf => {
                            html += `
                                <div class="card">
                                    <img src="${turf.image_url || 'https://via.placeholder.com/400x200?text=No+Image'}" alt="${turf.name}" class="card-img" onerror="this.src='https://via.placeholder.com/400x200?text=Turf'">
                                    <div class="card-body">
                                        <h3 class="card-title">${turf.name}</h3>
                                        <p class="card-text">📍 ${turf.location}</p>
                                        <p class="card-text">${turf.description.substring(0, 100)}...</p>
                                        <div class="card-price">₹ ${turf.price_per_hour} / hour</div>
                                        <a href="login.php" class="btn" style="width:100%">Login to Book</a>
                                    </div>
                                </div>
                            `;
                        });
                    }
                    $('#publicTurfGrid').html(html);
                }
            }, 'json');
        });
    </script>
</body>
</html>
