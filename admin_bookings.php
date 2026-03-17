<?php
// admin_bookings.php
require_once 'config.php';
requireAdmin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Bookings - Admin Panel</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <nav class="navbar">
        <a href="admin_dashboard.php" class="navbar-brand">⚽ Admin Panel</a>
        <ul class="nav-links">
            <li><a href="admin_dashboard.php">Dashboard</a></li>
            <li><a href="admin_turfs.php">Manage Turfs</a></li>
            <li><a href="admin_bookings.php" style="color:var(--primary-color)">Manage Bookings</a></li>
            <li><span style="font-weight:600;">Admin: <?= htmlspecialchars($_SESSION['user_name']) ?></span></li>
            <li><a href="#" id="logoutBtn" class="btn btn-secondary">Logout</a></li>
        </ul>
    </nav>

    <div class="container">
        <h2>Manage Bookings</h2>
        
        <div class="table-responsive" style="margin-top:2rem;">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User</th>
                        <th>Turf</th>
                        <th>Date & Time</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="adminBookingsTable">
                    <tr><td colspan="6" style="text-align:center;">Loading...</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <footer>
        <p>&copy; 2026 Admin Panel - Turf Booking</p>
    </footer>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="assets/js/script.js"></script>
    <script>
        $(document).ready(function() {
            loadBookings();

            function loadBookings() {
                $.get('api/bookings.php?action=all_bookings', function(response) {
                    if(response.status === 'success') {
                        let html = '';
                        if(response.data.length === 0) {
                            html = '<tr><td colspan="6" style="text-align:center;">No bookings found.</td></tr>';
                        } else {
                            response.data.forEach(b => {
                                html += `
                                    <tr>
                                        <td>#${b.id}</td>
                                        <td>${b.user_name}<br><small style="color:#6b7280">${b.user_email}</small></td>
                                        <td>${b.turf_name}</td>
                                        <td>${b.booking_date}<br><small>${b.start_time.substring(0,5)} - ${b.end_time.substring(0,5)}</small></td>
                                        <td><span class="badge badge-${b.status}">${b.status.toUpperCase()}</span></td>
                                        <td>
                                            <select onchange="updateStatus(${b.id}, this.value)" class="form-control" style="width: auto; padding: 0.25rem; font-size: 0.875rem;">
                                                <option value="pending" ${b.status === 'pending' ? 'selected' : ''}>Pending</option>
                                                <option value="confirmed" ${b.status === 'confirmed' ? 'selected' : ''}>Confirmed</option>
                                                <option value="cancelled" ${b.status === 'cancelled' ? 'selected' : ''}>Cancelled</option>
                                            </select>
                                        </td>
                                    </tr>
                                `;
                            });
                        }
                        $('#adminBookingsTable').html(html);
                    }
                }, 'json');
            }

            window.updateStatus = function(id, status) {
                if(confirm('Change booking status to ' + status + '?')) {
                    $.post('api/bookings.php', { action: 'update_status', id: id, status: status }, function(response) {
                        if(response.status === 'success') {
                            loadBookings();
                        } else {
                            alert(response.message);
                            loadBookings(); // reset dropdown
                        }
                    }, 'json');
                } else {
                    loadBookings(); // reset dropdown if cancelled
                }
            }
        });
    </script>
</body>
</html>
