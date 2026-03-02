<?php
// Start session to retrieve booking data
session_start();

// Check if booking was successful
if (!isset($_SESSION['booking_success']) || !$_SESSION['booking_success']) {
    header('Location: booking.php');
    exit();
}

// Get booking details from session
$booking = $_SESSION['last_booking'] ?? [];

// Clear success flag after displaying
unset($_SESSION['booking_success']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Successful - Rolsa Technology</title>
    <link rel="stylesheet" href="dashboard.css">
    <link rel="stylesheet" href="booking.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <style>
        /* SUCCESS MESSAGE STYLES */
        .success-container {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 80vh;
            padding: 2rem;
        }

        .success-message {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
            padding: 3rem 2.5rem;
            text-align: center;
            max-width: 600px;
            animation: slideIn 0.5s ease;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .success-icon {
            width: 80px;
            height: 80px;
            background-color: #00BB32;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 3rem;
            color: white;
            animation: scaleUp 0.5s ease;
        }

        @keyframes scaleUp {
            from {
                transform: scale(0.5);
            }
            to {
                transform: scale(1);
            }
        }

        .success-title {
            font-size: 2.2rem;
            color: #333;
            margin-bottom: 0.5rem;
            font-weight: bold;
        }

        .success-subtitle {
            font-size: 1.1rem;
            color: #666;
            margin-bottom: 2rem;
            line-height: 1.6;
        }

        .booking-details {
            background-color: #f9f9f9;
            padding: 1.5rem;
            border-radius: 8px;
            margin: 2rem 0;
            text-align: left;
            border-left: 4px solid #00BB32;
        }

        .booking-detail-item {
            display: flex;
            justify-content: space-between;
            padding: 0.75rem 0;
            font-size: 0.95rem;
            border-bottom: 1px solid #eee;
        }

        .booking-detail-item:last-child {
            border-bottom: none;
        }

        .detail-label {
            font-weight: 600;
            color: #333;
        }

        .detail-value {
            color: #00BB32;
            font-weight: 600;
        }

        .confirmation-message {
            color: #666;
            font-size: 0.95rem;
            margin: 1.5rem 0;
            line-height: 1.6;
        }

        .action-buttons {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
            flex-wrap: wrap;
            justify-content: center;
        }

        .btn-primary {
            flex: 1;
            min-width: 150px;
            padding: 0.9rem 1.5rem;
            background-color: #00BB32;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            transition: background-color 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #00a02a;
        }

        .btn-secondary {
            flex: 1;
            min-width: 150px;
            padding: 0.9rem 1.5rem;
            background-color: transparent;
            color: #00BB32;
            border: 2px solid #00BB32;
            border-radius: 5px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
        }

        .btn-secondary:hover {
            background-color: #f0f8f5;
        }

        @media (max-width: 600px) {
            .success-message {
                padding: 2rem 1.5rem;
            }

            .success-title {
                font-size: 1.8rem;
            }

            .action-buttons {
                flex-direction: column;
            }

            .btn-primary,
            .btn-secondary {
                width: 100%;
            }
        }
    </style>
</head>
<body>

    <div class="container">
        <!-- NAVIGATION SIDEBAR -->
        <nav>
            <ul>
                <li><a href="#" class="logo">
                    <img src="logo.png">
                    <span class="nav-item">dashboard</span>
                </a></li>
                <li><a href="dashboard.php">
                    <i class="fas fa-home"></i>
                    <span class="nav-item">Home</span>
                </a></li>
                <li><a href="">
                    <i class="fas fa-user"></i>
                    <span class="nav-item">Profile</span>
                </a></li>
                <li><a href="carbon.php">
                    <i class="fa-solid fa-shoe-prints"></i>
                    <span class="nav-item">Carbon Footprint</span>
                </a></li>
                <li><a href="booking.php" class="active">
                    <i class="fa-solid fa-calendar"></i>
                    <span class="nav-item">Bookings</span>
                </a></li>
                <li><a href="">
                    <i class="fas fa-cog"></i>
                    <span class="nav-item">Settings</span>
                </a></li>
                <li><a href="">
                    <i class="fas fa-question-circle"></i>
                    <span class="nav-item">Help</span>
                </a></li>
                <li><a href="rolsa.php" class="logout">
                    <i class="fas fa-sign-out"></i>
                    <span class="nav-item">Log out</span>
                </a></li>
            </ul>
        </nav>

        <!-- MAIN CONTENT AREA -->
        <main class="main-content">
            <div class="success-container">
                <div class="success-message">
                    <!-- SUCCESS ICON -->
                    <div class="success-icon">
                        <i class="fas fa-check"></i>
                    </div>

                    <!-- SUCCESS TITLE -->
                    <h1 class="success-title">Booking Confirmed!</h1>

                    <!-- SUCCESS SUBTITLE -->
                    <p class="success-subtitle">
                        Your consultation booking has been successfully completed. 
                        We're excited to meet with you!
                    </p>

                    <!-- BOOKING DETAILS -->
                    <div class="booking-details">
                        <div class="booking-detail-item">
                            <span class="detail-label">Name:</span>
                            <span class="detail-value"><?= htmlspecialchars($booking['name'] ?? 'N/A') ?></span>
                        </div>
                        <div class="booking-detail-item">
                            <span class="detail-label">Email:</span>
                            <span class="detail-value"><?= htmlspecialchars($booking['email'] ?? 'N/A') ?></span>
                        </div>
                        <div class="booking-detail-item">
                            <span class="detail-label">Service:</span>
                            <span class="detail-value"><?= htmlspecialchars($booking['service'] ?? 'N/A') ?></span>
                        </div>
                        <div class="booking-detail-item">
                            <span class="detail-label">Date:</span>
                            <span class="detail-value"><?= htmlspecialchars($booking['date'] ?? 'N/A') ?></span>
                        </div>
                        <div class="booking-detail-item">
                            <span class="detail-label">Time:</span>
                            <span class="detail-value"><?= htmlspecialchars($booking['time'] ?? 'N/A') ?></span>
                        </div>
                    </div>

                    <!-- CONFIRMATION MESSAGE -->
                    <p class="confirmation-message">
                        A confirmation email has been sent to <strong><?= htmlspecialchars($booking['email'] ?? '') ?></strong>. 
                        Please check your email for details and our contact information.
                    </p>

                    <!-- ACTION BUTTONS -->
                    <div class="action-buttons">
                        <a href="dashboard.php" class="btn-primary">
                            <i class="fas fa-arrow-left"></i> Back to Dashboard
                        </a>
                        <a href="booking.php" class="btn-secondary">
                            <i class="fas fa-plus"></i> New Booking
                        </a>
                    </div>
                </div>
            </div>
        </main>
    </div>

</body>
</html>
