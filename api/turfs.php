<?php
// api/turfs.php
require_once '../config.php';
header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];
$action = $_REQUEST['action'] ?? '';

// Fetch Turfs (Public / User Dashboard)
if ($method === 'GET' && $action === 'fetch') {
    $stmt = $pdo->query("SELECT * FROM turfs ORDER BY created_at DESC");
    $turfs = $stmt->fetchAll();
    echo json_encode(['status' => 'success', 'data' => $turfs]);
    exit;
}

// Below actions require Admin Privileges
requireAdmin();

if ($method === 'POST' && $action === 'add') {
    $name = trim($_POST['name'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $price = $_POST['price'] ?? 0;
    $description = trim($_POST['description'] ?? '');
    $image_url = trim($_POST['image_url'] ?? '');

    if (empty($name) || empty($location) || empty($price)) {
        echo json_encode(['status' => 'error', 'message' => 'Name, location, and price are required.']);
        exit;
    }

    $stmt = $pdo->prepare("INSERT INTO turfs (name, location, price_per_hour, image_url, description) VALUES (?, ?, ?, ?, ?)");
    if ($stmt->execute([$name, $location, $price, $image_url, $description])) {
        echo json_encode(['status' => 'success', 'message' => 'Turf added successfully!']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to add turf.']);
    }
    exit;
}

if ($method === 'POST' && $action === 'edit') {
    $id = $_POST['id'] ?? 0;
    $name = trim($_POST['name'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $price = $_POST['price'] ?? 0;
    $description = trim($_POST['description'] ?? '');
    $image_url = trim($_POST['image_url'] ?? '');

    $stmt = $pdo->prepare("UPDATE turfs SET name=?, location=?, price_per_hour=?, image_url=?, description=? WHERE id=?");
    if ($stmt->execute([$name, $location, $price, $image_url, $description, $id])) {
        echo json_encode(['status' => 'success', 'message' => 'Turf updated successfully!']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to update turf.']);
    }
    exit;
}

if ($method === 'POST' && $action === 'delete') {
    $id = $_POST['id'] ?? 0;
    $stmt = $pdo->prepare("DELETE FROM turfs WHERE id=?");
    if ($stmt->execute([$id])) {
        echo json_encode(['status' => 'success', 'message' => 'Turf deleted successfully!']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to delete turf.']);
    }
    exit;
}

echo json_encode(['status' => 'error', 'message' => 'Invalid action.']);
?>
