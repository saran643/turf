<?php
// admin_dashboard.php
require_once 'config.php';
requireAdmin();

// Fetch summary stats
$stats = [
    'users' => $pdo->query("SELECT COUNT(*) FROM users WHERE role='user'")->fetchColumn(),
    'turfs' => $pdo->query("SELECT COUNT(*) FROM turfs")->fetchColumn(),
    'bookings' => $pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn(),
    'revenue' => $pdo->query("
        SELECT COALESCE(SUM(TIME_TO_SEC(TIMEDIFF(b.end_time, b.start_time))/3600 * t.price_per_hour), 0) 
        FROM bookings b JOIN turfs t ON b.turf_id = t.id WHERE b.status='confirmed'
    ")->fetchColumn()
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Turf Booking</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; margin-top: 2rem; }
        .stat-card { background: var(--card-bg); padding: 2rem; border-radius: 1rem; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); text-align: center; }
        .stat-card h3 { color: #6b7280; font-size: 1rem; margin-bottom: 0.5rem; }
        .stat-card .value { font-size: 2.5rem; font-weight: 700; color: var(--primary-color); }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="admin_dashboard.php" class="navbar-brand">⚽ Admin Panel</a>
        <ul class="nav-links">
            <li><a href="admin_dashboard.php" style="color:var(--primary-color)">Dashboard</a></li>
            <li><a href="admin_turfs.php">Manage Turfs</a></li>
            <li><a href="admin_bookings.php">Manage Bookings</a></li>
            <li><span style="font-weight:600;">Admin: <?= htmlspecialchars($_SESSION['user_name']) ?></span></li>
            <li><a href="#" id="logoutBtn" class="btn btn-secondary">Logout</a></li>
        </ul>
    </nav>

    <div class="container">
        <h2>Admin Overview</h2>
        
        <div class="stats-grid">
            <div class="stat-card">
                <h3>Total Users</h3>
                <div class="value"><?= $stats['users'] ?></div>
            </div>
            <div class="stat-card">
                <h3>Total Turfs</h3>
                <div class="value"><?= $stats['turfs'] ?></div>
            </div>
            <div class="stat-card">
                <h3>Total Bookings</h3>
                <div class="value"><?= $stats['bookings'] ?></div>
            </div>
            <div class="stat-card">
                <h3>Est. Revenue</h3>
                <div class="value">₹ <?= number_format($stats['revenue'], 2) ?></div>
            </div>
        </div>
    </div>

    <footer>
        <p>&copy; 2026 Admin Panel - Turf Booking</p>
    </footer>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="assets/js/script.js"></script>
</body>
</html>
