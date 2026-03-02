<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rolsa Dashboard</title>
    <link rel="stylesheet" href="dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
</head>
<body>

    <div class="container">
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
                <li><a href="booking.php">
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

        <section class="main">
            <div class="main-top">
                <h1>Welcome to Your Dashboard <?php echo isset($_SESSION['name']) ? ', '.htmlspecialchars($_SESSION['name']) : ''; ?>!</h1>
                <i class="fas fa-user-cog"></i>
            </div></br></br></br>
            <div class="main-home">
                <div class="card">
                    <i class="fa-solid fa-calculator"></i>
                    <h3>Want to know your footprint?</h3>
                    <p>Check out our calculator!</p>
                    <a href="carbon.php" class="btn">Calculater</a>
                </div>
                <div class="card">
                    <i class="fa-solid fa-calendar"></i>
                    <h3> Want to consult with us? </h3>
                    <p>Book a consultation now!</p>
                    <a href="booking.php" class="btn">Book Now</a>
                </div>
                <div class="card">
                    <i class="fa-solid fa-hammer"></i>
                    <h3>Want us to install a product?</h3>
                    <p>Book an instalment now!</p>
                    <a href="booking.php" class="btn">Book Now</a>
                </div>
            </div>
        </br></br></br>
            <section class="main-course">
                <h1>Announcements</h1>
                <div class="course-box">
                    <h2>What' New?</h2>
                    </br>
                    <p>We have recently developed a calculator with calculates the amount of energy you use! Amazing isn't it?</br></br>This helps us know what to reduce and improve, helping the environment.</br></br>Why dont you try it out?</p>
                </div>

                <div class="course-box">
                    <h2>New Products?</h2>
                    </br>
                    <p> We are bringing new products into the company for more variety, isn't this exciting! </br></br> Discounts will be available as soon as they have arrived, I'm sure you don't want to miss out on this opportunity.</br></br> Any questions? Please feel free to contact us through our email or number</br></br></p>
            </section>
        </section>
    </div>
    
</body>
</html>