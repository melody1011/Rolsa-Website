<?php
session_start();
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: bookings_admin.php');
    exit();
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
action = $_POST['action'] ?? '';
$allowed = ['cancel' => 'cancelled', 'complete' => 'completed'];

if ($id <= 0 || !array_key_exists($action, $allowed)) {
    $_SESSION['flash_error'] = 'Invalid request.';
    header('Location: bookings_admin.php');
    exit();
}

$newStatus = $allowed[$action];

$stmt = $conn->prepare('UPDATE bookings SET status = ? WHERE id = ?');
if (!$stmt) {
    $_SESSION['flash_error'] = 'Database error: ' . $conn->error;
    header('Location: bookings_admin.php');
    exit();
}

$stmt->bind_param('si', $newStatus, $id);
if ($stmt->execute()) {
    $_SESSION['flash_success'] = 'Booking status updated to "' . $newStatus . '".';
} else {
    $_SESSION['flash_error'] = 'Failed to update booking: ' . $stmt->error;
}
$stmt->close();
$conn->close();

header('Location: bookings_admin.php');
exit();
?>