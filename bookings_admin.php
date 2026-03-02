<?php
session_start();
require_once 'config.php';

// Read flash messages
$flash_success = $_SESSION['flash_success'] ?? '';
$flash_error = $_SESSION['flash_error'] ?? '';
unset($_SESSION['flash_success'], $_SESSION['flash_error']);

// Filters
$statusFilter = $_GET['status'] ?? '';
$serviceFilter = $_GET['service'] ?? '';
$search = $_GET['q'] ?? '';

// Build query with optional filters
$where = [];
$params = [];
$types = '';

if ($statusFilter !== '') {
    $where[] = 'status = ?';
    $params[] = $statusFilter;
    $types .= 's';
}

if ($serviceFilter !== '') {
    $where[] = 'service = ?';
    $params[] = $serviceFilter;
    $types .= 's';
}

if ($search !== '') {
    $where[] = '(name LIKE ? OR email LIKE ? OR booking_id LIKE ?)';
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $types .= 'sss';
}

$sql = 'SELECT id, booking_id, name, email, phone, service, date, time, status, booking_date FROM bookings';
if (!empty($where)) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}
$sql .= ' ORDER BY booking_date DESC';

$stmt = $conn->prepare($sql);
if ($stmt) {
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    $bookings = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
} else {
    $bookings = [];
    $_SESSION['flash_error'] = 'Database error: ' . $conn->error;
}

// Fetch distinct services and statuses for filters
$serviceList = [];
$statusList = [];
$res = $conn->query('SELECT DISTINCT service FROM bookings');
if ($res) {
    while ($r = $res->fetch_assoc()) $serviceList[] = $r['service'];
}

$res2 = $conn->query('SELECT DISTINCT status FROM bookings');
if ($res2) {
    while ($r = $res2->fetch_assoc()) $statusList[] = $r['status'];
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manage Bookings - Rolsa</title>
    <link rel="stylesheet" href="dashboard.css">
    <link rel="stylesheet" href="booking.css">
    <style>
        .table { width: 100%; border-collapse: collapse; }
        .table th, .table td { padding: .6rem; border-bottom: 1px solid #eee; text-align: left; }
        .table th { background: #f7f7f7; font-weight: 700; }
        .actions form { display: inline-block; margin: 0 4px; }
        .badge { display:inline-block; padding: .25rem .5rem; border-radius: 4px; font-size: .9rem; }
        .badge.confirmed { background:#e6f7ec; color:#007a25; border:1px solid #c8f0d8; }
        .badge.cancelled { background:#fdecea; color:#a12a2a; border:1px solid #f5c7c7; }
        .badge.completed { background:#eef6ff; color:#0b4a8f; border:1px solid #dbeeff; }
        .filters { display:flex; gap:1rem; align-items:center; margin-bottom:1rem; }
        .filters input[type=text], .filters select { padding:.5rem; }
    </style>
</head>
<body>
    <div class="container">
        <!-- Sidebar omitted (reuse existing nav in booking pages) -->
        <nav>
            <ul>
                <li><a href="#" class="logo"><img src="logo.png"><span class="nav-item">dashboard</span></a></li>
                <li><a href="dashboard.php"><i class="fas fa-home"></i><span class="nav-item">Home</span></a></li>
                <li><a href="booking.php"><i class="fa-solid fa-calendar"></i><span class="nav-item">Bookings</span></a></li>
            </ul>
        </nav>

        <main class="main-content">
            <div class="page-header">
                <h1>Bookings Management</h1>
                <p>View, filter, and manage customer bookings</p>
            </div>

            <?php if ($flash_success): ?>
                <div class="alert success"><?= htmlspecialchars($flash_success) ?></div>
            <?php endif; ?>
            <?php if ($flash_error): ?>
                <div class="alert error"><?= htmlspecialchars($flash_error) ?></div>
            <?php endif; ?>

            <div class="filters">
                <form method="get" style="display:flex;gap:1rem;align-items:center;">
                    <input type="text" name="q" placeholder="Search by name, email, or ID" value="<?= htmlspecialchars($search) ?>">
                    <select name="service">
                        <option value="">All services</option>
                        <?php foreach ($serviceList as $s): ?>
                            <option value="<?= htmlspecialchars($s) ?>" <?= $s === $serviceFilter ? 'selected' : '' ?>><?= htmlspecialchars($s) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <select name="status">
                        <option value="">All statuses</option>
                        <?php foreach ($statusList as $st): ?>
                            <option value="<?= htmlspecialchars($st) ?>" <?= $st === $statusFilter ? 'selected' : '' ?>><?= htmlspecialchars($st) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="btn-submit">Filter</button>
                    <a href="bookings_admin.php" class="btn-cancel">Clear</a>
                </form>
            </div>

            <div class="booking-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Booking ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Service</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($bookings)): ?>
                            <tr><td colspan="9">No bookings found.</td></tr>
                        <?php else: ?>
                            <?php foreach ($bookings as $b): ?>
                                <tr>
                                    <td><?= (int)$b['id'] ?></td>
                                    <td><?= htmlspecialchars($b['booking_id']) ?></td>
                                    <td><?= htmlspecialchars($b['name']) ?></td>
                                    <td><?= htmlspecialchars($b['email']) ?></td>
                                    <td><?= htmlspecialchars($b['service']) ?></td>
                                    <td><?= htmlspecialchars($b['date']) ?></td>
                                    <td><?= htmlspecialchars($b['time']) ?></td>
                                    <td>
                                        <span class="badge <?= htmlspecialchars($b['status']) ?>"><?= htmlspecialchars(ucfirst($b['status'])) ?></span>
                                    </td>
                                    <td class="actions">
                                        <!-- View details button (simple link to success page or modal) -->
                                        <a href="booking_success.php" class="btn-cancel" title="View (opens last booking demo)">View</a>

                                        <?php if ($b['status'] !== 'cancelled'): ?>
                                            <form method="post" action="manage_booking_action.php" onsubmit="return confirm('Are you sure you want to cancel this booking?');" style="display:inline">
                                                <input type="hidden" name="id" value="<?= (int)$b['id'] ?>">
                                                <input type="hidden" name="action" value="cancel">
                                                <button type="submit" class="btn-reset">Cancel</button>
                                            </form>
                                        <?php endif; ?>

                                        <?php if ($b['status'] !== 'completed'): ?>
                                            <form method="post" action="manage_booking_action.php" onsubmit="return confirm('Mark booking as completed?');" style="display:inline">
                                                <input type="hidden" name="id" value="<?= (int)$b['id'] ?>">
                                                <input type="hidden" name="action" value="complete">
                                                <button type="submit" class="btn-submit">Complete</button>
                                            </form>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

</body>
</html>