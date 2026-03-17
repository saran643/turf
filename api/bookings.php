<?php
// api/bookings.php
require_once '../config.php';
header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];
$action = $_REQUEST['action'] ?? '';

requireLogin();

if ($method === 'POST' && $action === 'book') {
    $user_id = $_SESSION['user_id'];
    $turf_id = $_POST['turf_id'] ?? 0;
    $date = $_POST['date'] ?? '';
    $start_time = $_POST['start_time'] ?? '';
    $end_time = $_POST['end_time'] ?? '';

    if (empty($turf_id) || empty($date) || empty($start_time) || empty($end_time)) {
        echo json_encode(['status' => 'error', 'message' => 'All fields are required.']);
        exit;
    }

    if (strtotime($start_time) >= strtotime($end_time)) {
        echo json_encode(['status' => 'error', 'message' => 'End time must be after start time.']);
        exit;
    }

    // Check for double booking
    // A booking overlaps if (new_start < exist_end) AND (new_end > exist_start)
    // We only check against non-cancelled bookings
    $stmt = $pdo->prepare("
        SELECT id FROM bookings 
        WHERE turf_id = ? 
        AND booking_date = ? 
        AND status != 'cancelled'
        AND start_time < ? 
        AND end_time > ?
    ");
    $stmt->execute([$turf_id, $date, $end_time, $start_time]);

    if ($stmt->fetch()) {
        echo json_encode(['status' => 'error', 'message' => 'The selected time slot overlaps with an existing booking. Please choose another time.']);
        exit;
    }

    $stmt = $pdo->prepare("INSERT INTO bookings (user_id, turf_id, booking_date, start_time, end_time, status) VALUES (?, ?, ?, ?, ?, 'pending')");
    if ($stmt->execute([$user_id, $turf_id, $date, $start_time, $end_time])) {
        echo json_encode(['status' => 'success', 'message' => 'Booking successful! Wait for admin confirmation.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to book turf.']);
    }
    exit;
}

if ($method === 'GET' && $action === 'my_bookings') {
    $user_id = $_SESSION['user_id'];
    $stmt = $pdo->prepare("
        SELECT b.*, t.name as turf_name, t.location, t.price_per_hour
        FROM bookings b
        JOIN turfs t ON b.turf_id = t.id
        WHERE b.user_id = ?
        ORDER BY b.booking_date DESC, b.start_time DESC
    ");
    $stmt->execute([$user_id]);
    $bookings = $stmt->fetchAll();
    echo json_encode(['status' => 'success', 'data' => $bookings]);
    exit;
}

// Admin logic for managing bookings
if (isAdmin()) {
    if ($method === 'GET' && $action === 'all_bookings') {
        $stmt = $pdo->query("
            SELECT b.*, u.name as user_name, u.email as user_email, t.name as turf_name 
            FROM bookings b
            JOIN users u ON b.user_id = u.id
            JOIN turfs t ON b.turf_id = t.id
            ORDER BY b.created_at DESC
        ");
        $bookings = $stmt->fetchAll();
        echo json_encode(['status' => 'success', 'data' => $bookings]);
        exit;
    }

    if ($method === 'POST' && $action === 'update_status') {
        $id = $_POST['id'] ?? 0;
        $status = $_POST['status'] ?? '';
        if (!in_array($status, ['pending', 'confirmed', 'cancelled'])) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid status.']);
            exit;
        }

        $stmt = $pdo->prepare("UPDATE bookings SET status=? WHERE id=?");
        if ($stmt->execute([$status, $id])) {
            echo json_encode(['status' => 'success', 'message' => 'Booking status updated!']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to update status.']);
        }
        exit;
    }
}

echo json_encode(['status' => 'error', 'message' => 'Invalid action or unauthorized.']);
?>
