<?php
// Start session to manage booking data
session_start();

// Use existing DB connection settings
require_once 'config.php';

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Sanitize and validate form inputs
    $name = htmlspecialchars(trim($_POST['name'] ?? ''));
    $email = htmlspecialchars(trim($_POST['email'] ?? ''));
    $phone = htmlspecialchars(trim($_POST['phone'] ?? ''));
    $service = htmlspecialchars(trim($_POST['service'] ?? ''));
    $date = htmlspecialchars(trim($_POST['date'] ?? ''));
    $time = htmlspecialchars(trim($_POST['time'] ?? ''));
    $notes = htmlspecialchars(trim($_POST['notes'] ?? ''));
    $agree = isset($_POST['agree']);
    
    // Validate all required fields
    $errors = [];
    
    if (empty($name)) {
        $errors[] = "Full name is required";
    }
    
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Valid email address is required";
    }
    
    if (empty($phone)) {
        $errors[] = "Phone number is required";
    }
    
    if (empty($service)) {
        $errors[] = "Service type is required";
    }
    
    if (empty($date)) {
        $errors[] = "Preferred date is required";
    }
    
    if (empty($time)) {
        $errors[] = "Preferred time is required";
    }
    
    if (!$agree) {
        $errors[] = "You must agree to the terms and conditions";
    }
    
    // If there are errors, redirect back with error messages
    if (!empty($errors)) {
        $_SESSION['booking_errors'] = $errors;
        $_SESSION['booking_form_data'] = [
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'service' => $service,
            'date' => $date,
            'time' => $time,
            'notes' => $notes
        ];
        header('Location: booking.php');
        exit();
    }

    // Generate unique booking id
    $booking_id = 'BOOK-' . date('YmdHis') . '-' . rand(1000, 9999);
    $booking_date = date('Y-m-d H:i:s');
    $status = 'confirmed';

    // Ensure bookings table exists
    $createTableSQL = "CREATE TABLE IF NOT EXISTS bookings (
        id INT AUTO_INCREMENT PRIMARY KEY,
        booking_id VARCHAR(50) UNIQUE,
        name VARCHAR(255),
        email VARCHAR(255),
        phone VARCHAR(50),
        service VARCHAR(100),
        date DATE,
        time TIME,
        notes TEXT,
        booking_date DATETIME,
        status VARCHAR(50)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

    if (!$conn->query($createTableSQL)) {
        $_SESSION['booking_errors'] = ["Database error (create table): " . $conn->error];
        header('Location: booking.php');
        exit();
    }

    // Insert booking into database using prepared statement
    $insertSQL = "INSERT INTO bookings (booking_id, name, email, phone, service, date, time, notes, booking_date, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($insertSQL);

    if (!$stmt) {
        $_SESSION['booking_errors'] = ["Database error (prepare): " . $conn->error];
        header('Location: booking.php');
        exit();
    }

    $stmt->bind_param('ssssssssss', $booking_id, $name, $email, $phone, $service, $date, $time, $notes, $booking_date, $status);

    if (!$stmt->execute()) {
        $_SESSION['booking_errors'] = ["Database error (execute): " . $stmt->error];
        header('Location: booking.php');
        exit();
    }

    // Prepare booking data for session and success page
    $booking_data = [
        'db_id' => $stmt->insert_id ?: $conn->insert_id,
        'booking_id' => $booking_id,
        'name' => $name,
        'email' => $email,
        'phone' => $phone,
        'service' => $service,
        'date' => $date,
        'time' => $time,
        'notes' => $notes,
        'booking_date' => $booking_date,
        'status' => $status
    ];

    // Store booking in session
    $_SESSION['last_booking'] = $booking_data;
    $_SESSION['booking_success'] = true;

    // Close statement and connection
    $stmt->close();
    $conn->close();

    // Redirect to success page
    header('Location: booking_success.php');
    exit();
} else {
    // If form wasn't submitted, redirect to booking page
    header('Location: booking.php');
    exit();
}
?>
