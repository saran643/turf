<?php
// book.php
require_once 'config.php';
requireLogin();

$turf_id = $_GET['id'] ?? 0;
if (!$turf_id) {
    header("Location: dashboard.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM turfs WHERE id = ?");
$stmt->execute([$turf_id]);
$turf = $stmt->fetch();

if (!$turf) {
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Turf - <?= htmlspecialchars($turf['name']) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .booking-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-top: 2rem;
            background: var(--card-bg);
            padding: 2rem;
            border-radius: 1rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }
        @media (max-width: 768px) {
            .booking-container { grid-template-columns: 1fr; }
        }
        .turf-details img {
            width: 100%;
            border-radius: 0.5rem;
            margin-bottom: 1rem;
            height: 300px;
            object-fit: cover;
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="index.php" class="navbar-brand">⚽ Turf Booking</a>
        <ul class="nav-links">
            <li><a href="dashboard.php">Available Turfs</a></li>
            <li><a href="my_bookings.php">My Bookings</a></li>
            <li><a href="#" id="logoutBtn" class="btn btn-secondary">Logout</a></li>
        </ul>
    </nav>

    <div class="container">
        <h2>Book a Slot</h2>
        <div class="booking-container">
            <div class="turf-details">
                <img src="<?= htmlspecialchars($turf['image_url'] ?: 'https://via.placeholder.com/600x400?text=Turf') ?>" alt="<?= htmlspecialchars($turf['name']) ?>" onerror="this.src='https://via.placeholder.com/600x400?text=Turf'">
                <h3><?= htmlspecialchars($turf['name']) ?></h3>
                <p>📍 <?= htmlspecialchars($turf['location']) ?></p>
                <div class="card-price" style="margin-top: 1rem;">₹ <?= htmlspecialchars($turf['price_per_hour']) ?> / hour</div>
                <p style="color: #6b7280; margin-top: 1rem; white-space: pre-line;"><?= htmlspecialchars($turf['description']) ?></p>
            </div>

            <div class="booking-form">
                <div id="bookingAlert" class="alert"></div>
                <form id="bookForm">
                    <input type="hidden" name="action" value="book">
                    <input type="hidden" name="turf_id" value="<?= $turf['id'] ?>">

                    <div class="form-group">
                        <label for="date">Select Date</label>
                        <input type="date" id="date" name="date" class="form-control" required min="<?= date('Y-m-d') ?>">
                    </div>

                    <div class="form-group">
                        <label for="start_time">Start Time</label>
                        <input type="time" id="start_time" name="start_time" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label for="end_time">End Time</label>
                        <input type="time" id="end_time" name="end_time" class="form-control" required>
                    </div>

                    <p style="font-size: 0.875rem; color: #6b7280; margin-bottom: 1.5rem;">Total price will be calculated at the venue based on hourly rate.</p>

                    <button type="submit" class="btn">Confirm Booking</button>
                    <a href="dashboard.php" class="btn btn-secondary" style="margin-left: 0.5rem;">Cancel</a>
                </form>
            </div>
        </div>
    </div>

    <footer>
        <p>&copy; 2026 Turf Booking System</p>
    </footer>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="assets/js/script.js"></script>
    <script>
        $(document).ready(function() {
            $('#bookForm').on('submit', function(e) {
                e.preventDefault();
                const $btn = $(this).find('button[type="submit"]');
                const $alert = $('#bookingAlert');
                
                $btn.text('Booking...').prop('disabled', true);
                $alert.hide().removeClass('alert-error alert-success');

                $.ajax({
                    url: 'api/bookings.php',
                    type: 'POST',
                    data: $(this).serialize(),
                    dataType: 'json',
                    success: function(response) {
                        if(response.status === 'success') {
                            $alert.addClass('alert-success').text(response.message).show();
                            setTimeout(() => {
                                window.location.href = 'my_bookings.php';
                            }, 1500);
                        } else {
                            $alert.addClass('alert-error').text(response.message).show();
                            $btn.text('Confirm Booking').prop('disabled', false);
                        }
                    },
                    error: function() {
                        $alert.addClass('alert-error').text('An error occurred.').show();
                        $btn.text('Confirm Booking').prop('disabled', false);
                    }
                });
            });
        });
    </script>
</body>
</html>
