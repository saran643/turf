<?php
// dashboard.php
require_once 'config.php';
requireLogin();
if (isAdmin()) {
    header("Location: admin_dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Turf Booking</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            border-bottom: 1px solid var(--border-color);
            padding-bottom: 1rem;
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="index.php" class="navbar-brand">⚽ Turf Booking</a>
        <ul class="nav-links">
            <li><a href="dashboard.php" style="color:var(--primary-color)">Available Turfs</a></li>
            <li><a href="my_bookings.php">My Bookings</a></li>
            <li><span style="font-weight:600;">Hi, <?= htmlspecialchars($_SESSION['user_name']) ?></span></li>
            <li><a href="#" id="logoutBtn" class="btn btn-secondary">Logout</a></li>
        </ul>
    </nav>

    <div class="container">
        <div class="dashboard-header">
            <h2>Available Turfs</h2>
            <p>Select a turf to book a slot.</p>
        </div>

        <div class="turf-grid" id="turfGrid">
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
            // Fetch and display turfs for user
            fetchTurfs();

            function fetchTurfs() {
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
                                            <div class="card-price">₹ ${turf.price_per_hour} / hour</div>
                                            <a href="book.php?id=${turf.id}" class="btn" style="width:100%">Book Now</a>
                                        </div>
                                    </div>
                                `;
                            });
                        }
                        $('#turfGrid').html(html);
                    }
                }, 'json');
            }
        });
    </script>
</body>
</html>
