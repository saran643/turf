<?php
// admin_turfs.php
require_once 'config.php';
requireAdmin();

$stmt = $pdo->query("SELECT * FROM turfs ORDER BY created_at DESC");
$turfs = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Turfs - Admin Panel</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="admin_dashboard.php" class="navbar-brand">⚽ Admin Panel</a>
        <ul class="nav-links">
            <li><a href="admin_dashboard.php">Dashboard</a></li>
            <li><a href="admin_turfs.php" style="color:var(--primary-color)">Manage Turfs</a></li>
            <li><a href="admin_bookings.php">Manage Bookings</a></li>
            <li><span style="font-weight:600;">Admin: <?= htmlspecialchars($_SESSION['user_name']) ?></span></li>
            <li><a href="#" id="logoutBtn" class="btn btn-secondary">Logout</a></li>
        </ul>
    </nav>

    <div class="container">
        <div class="page-header">
            <h2>Manage Turfs</h2>
            <button class="btn" onclick="openAddModal()">+ Add New Turf</button>
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Location</th>
                        <th>Price/hr (₹)</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($turfs as $t): ?>
                    <tr>
                        <td><?= $t['id'] ?></td>
                        <td><?= htmlspecialchars($t['name']) ?></td>
                        <td><?= htmlspecialchars($t['location']) ?></td>
                        <td><?= htmlspecialchars($t['price_per_hour']) ?></td>
                        <td>
                            <button class="btn" style="padding: 0.25rem 0.5rem; font-size: 0.75rem;" onclick='openEditModal(<?= json_encode($t) ?>)'>Edit</button>
                            <button class="btn btn-danger" style="padding: 0.25rem 0.5rem; font-size: 0.75rem;" onclick="deleteTurf(<?= $t['id'] ?>)">Delete</button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if(empty($turfs)): ?>
                    <tr><td colspan="5" style="text-align: center;">No turfs found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add/Edit Modal (Reused) -->
    <div id="turfModal" class="modal-overlay">
        <div class="modal-content">
            <button class="modal-close" onclick="hideModal('turfModal')">&times;</button>
            <h2 id="modalTitle">Add Turf</h2>
            <div id="turfAlert" class="alert"></div>
            <form id="turfForm">
                <input type="hidden" id="turf_action" name="action" value="add">
                <input type="hidden" id="turf_id" name="id" value="">
                
                <div class="form-group">
                    <label>Name</label>
                    <input type="text" id="turf_name" name="name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Location</label>
                    <input type="text" id="turf_location" name="location" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Price Per Hour (₹)</label>
                    <input type="number" id="turf_price" name="price" step="0.01" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Image URL (Optional)</label>
                    <input type="url" id="turf_image" name="image_url" class="form-control">
                </div>
                <div class="form-group">
                    <label>Description (Optional)</label>
                    <textarea id="turf_desc" name="description" class="form-control" rows="3"></textarea>
                </div>
                <button type="submit" class="btn" style="width: 100%;">Save Turf</button>
            </form>
        </div>
    </div>

    <footer>
        <p>&copy; 2026 Admin Panel - Turf Booking</p>
    </footer>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="assets/js/script.js"></script>
    <script>
        function openAddModal() {
            $('#turfForm')[0].reset();
            $('#turf_action').val('add');
            $('#turf_id').val('');
            $('#modalTitle').text('Add Turf');
            $('#turfAlert').hide();
            showModal('turfModal');
        }

        function openEditModal(turf) {
            $('#turf_action').val('edit');
            $('#turf_id').val(turf.id);
            $('#turf_name').val(turf.name);
            $('#turf_location').val(turf.location);
            $('#turf_price').val(turf.price_per_hour);
            $('#turf_image').val(turf.image_url);
            $('#turf_desc').val(turf.description);
            $('#modalTitle').text('Edit Turf');
            $('#turfAlert').hide();
            showModal('turfModal');
        }

        function deleteTurf(id) {
            if(confirm('Are you sure you want to delete this turf? All associated bookings will be lost.')) {
                $.post('api/turfs.php', { action: 'delete', id: id }, function(response) {
                    if(response.status === 'success') {
                        location.reload();
                    } else {
                        alert(response.message);
                    }
                }, 'json');
            }
        }

        $(document).ready(function() {
            $('#turfForm').on('submit', function(e) {
                e.preventDefault();
                const $btn = $(this).find('button[type="submit"]');
                $btn.prop('disabled', true).text('Saving...');
                $('#turfAlert').hide();

                $.post('api/turfs.php', $(this).serialize(), function(response) {
                    if(response.status === 'success') {
                        $('#turfAlert').removeClass('alert-error').addClass('alert-success').text(response.message).show();
                        setTimeout(() => location.reload(), 1000);
                    } else {
                        $('#turfAlert').removeClass('alert-success').addClass('alert-error').text(response.message).show();
                        $btn.prop('disabled', false).text('Save Turf');
                    }
                }, 'json').fail(function() {
                    $('#turfAlert').removeClass('alert-success').addClass('alert-error').text('An error occurred.').show();
                    $btn.prop('disabled', false).text('Save Turf');
                });
            });
        });
    </script>
</body>
</html>
