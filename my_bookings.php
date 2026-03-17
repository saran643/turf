<?php
// my_bookings.php
require_once 'config.php';
requireLogin();
if (isAdmin()) {
    header("Location: admin_bookings.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings - Turf Booking</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .tabs { margin-bottom: 2rem; border-bottom: 1px solid var(--border-color); display: flex; gap: 1rem; }
        .tab { padding: 0.5rem 1rem; cursor: pointer; border-bottom: 2px solid transparent; font-weight: 500; }
        .tab.active { border-bottom-color: var(--primary-color); color: var(--primary-color); }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="index.php" class="navbar-brand">⚽ Turf Booking</a>
        <ul class="nav-links">
            <li><a href="dashboard.php">Available Turfs</a></li>
            <li><a href="my_bookings.php" style="color:var(--primary-color)">My Bookings</a></li>
            <li><span style="font-weight:600;">Hi, <?= htmlspecialchars($_SESSION['user_name']) ?></span></li>
            <li><a href="#" id="logoutBtn" class="btn btn-secondary">Logout</a></li>
        </ul>
    </nav>

    <div class="container">
        <h2>My Bookings</h2>
        <div class="table-responsive" style="margin-top:2rem;">
            <table>
                <thead>
                    <tr>
                        <th>Turf Name</th>
                        <th>Location</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Tot. Price (Est.)</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody id="bookingsTableBody">
                    <tr><td colspan="6" style="text-align:center;">Loading bookings...</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <footer>
        <p>&copy; 2026 Turf Booking System</p>
    </footer>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="assets/js/script.js"></script>
    <script>
        $(document).ready(function() {
            $.get('api/bookings.php?action=my_bookings', function(response) {
                if(response.status === 'success') {
                    const bookings = response.data;
                    let html = '';
                    if (bookings.length === 0) {
                        html = '<tr><td colspan="6" style="text-align:center;">You have no bookings yet.</td></tr>';
                    } else {
                        bookings.forEach(b => {
                            const start = new Date(`1970-01-01T${b.start_time}Z`);
                            const end = new Date(`1970-01-01T${b.end_time}Z`);
                            const hours = Math.abs(end - start) / 36e5;
                            const total = isNaN(hours) ? '-' : '₹ ' + (hours * b.price_per_hour).toFixed(2);
                            
                            html += `
                                <tr>
                                    <td><strong>${b.turf_name}</strong></td>
                                    <td>${b.location}</td>
                                    <td>${b.booking_date}</td>
                                    <td>${b.start_time.substring(0,5)} - ${b.end_time.substring(0,5)}</td>
                                    <td>${total}</td>
                                    <td><span class="badge badge-${b.status}">${b.status.toUpperCase()}</span></td>
                                </tr>
                            `;
                        });
                    }
                    $('#bookingsTableBody').html(html);
                }
            }, 'json');
        });
    </script>
</body>
</html>
