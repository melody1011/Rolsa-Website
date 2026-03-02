<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book a Consultation - Rolsa Technology</title>
    <link rel="stylesheet" href="dashboard.css">
    <link rel="stylesheet" href="booking.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
</head>
<body>

    <div class="container">
        <!-- NAVIGATION SIDEBAR -->
        <nav>
            <ul>
                <li><a href="#" class="logo">
                    <img src="logo.png" >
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
            <!-- PAGE HEADER -->
            <div class="page-header">
                <h1>Book a Consultation</h1>
                <p>Schedule your consultation with our experts</p>
            </div>

            <!-- BOOKING FORM SECTION -->
            <section class="booking-section">
                <div class="booking-container">
                    <!-- FORM TITLE -->
                    <h2 class="form-title">Consultation Booking</h2>
                    <p class="form-subtitle">Fill out the form below to schedule your consultation</p>

                    <!-- BOOKING FORM -->
                    <form action="process_booking.php" method="POST" class="booking-form">
                        
                        <!-- PERSONAL INFORMATION ROW -->
                        <div class="form-row">
                            <!-- Full Name Field -->
                            <div class="form-group">
                                <label for="name">Full Name *</label>
                                <input type="text" id="name" name="name" placeholder="Enter your full name" required>
                            </div>

                            <!-- Email Field -->
                            <div class="form-group">
                                <label for="email">Email Address *</label>
                                <input type="email" id="email" name="email" placeholder="Enter your email" required>
                            </div>
                        </div>

                        <!-- CONTACT INFORMATION ROW -->
                        <div class="form-row">
                            <!-- Phone Number Field -->
                            <div class="form-group">
                                <label for="phone">Phone Number *</label>
                                <input type="tel" id="phone" name="phone" placeholder="Enter your phone number" required>
                            </div>

                            <!-- Service Type Field -->
                            <div class="form-group">
                                <label for="service">Service Type *</label>
                                <select id="service" name="service" required>
                                    <option value="">-- Select a Service --</option>
                                    <option value="solar">Solar Panel Consultation</option>
                                    <option value="ev">EV Charger Consultation</option>
                                    <option value="smart">Smart Home Energy Tech Consultation</option>
                                    <option value="general">General Inquiry</option>
                                </select>
                            </div>
                        </div>

                        <!-- DATE AND TIME ROW -->
                        <div class="form-row">
                            <!-- Preferred Date Field -->
                            <div class="form-group">
                                <label for="date">Preferred Date *</label>
                                <input type="date" id="date" name="date" required>
                                <small class="form-hint">Select a date at least 2 days in advance</small>
                            </div>

                            <!-- Preferred Time Field -->
                            <div class="form-group">
                                <label for="time">Preferred Time *</label>
                                <input type="time" id="time" name="time" required>
                                <small class="form-hint">Available: 9:00 AM - 5:00 PM</small>
                            </div>
                        </div>

                        <!-- OPTIONAL NOTES SECTION -->
                        <div class="form-group full-width">
                            <label for="notes">Additional Notes (Optional)</label>
                            <textarea id="notes" name="notes" placeholder="Tell us more about your needs or any questions you have..." rows="5"></textarea>
                            <small class="form-hint">Maximum 500 characters</small>
                        </div>

                        <!-- FORM ACTIONS -->
                        <div class="form-actions">
                            <button type="submit" class="btn-submit">Book Consultation</button>
                            <button type="reset" class="btn-reset">Clear Form</button>
                            <a href="dashboard.php" class="btn-cancel">Cancel</a>
                        </div>

                        <!-- TERMS AND CONDITIONS -->
                        <div class="form-agreement">
                            <input type="checkbox" id="agree" name="agree" required>
                            <label for="agree">I agree to the terms and conditions and privacy policy</label>
                        </div>
                    </form>
                </div>
            </section>
        </main>
    </div>

</body>
</html>