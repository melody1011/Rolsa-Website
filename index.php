<?php

// Start session to access user data and form state across pages
session_start();

// Retrieve error messages from session if they exist, default to empty string
$errors = [
    'login' => $_SESSION['login_error']?? '',
    'register'=>$_SESSION['register_error']??''

];

// Determine which form was active when redirected here (default: 'login')
$activeForm=$_SESSION['active_form']?? 'login';

// Clear all session data to prevent errors from persisting across multiple page loads
session_unset();

/**
 * Helper function to display error messages if they exist
 * @param string $error - The error message to display
 * @return string - HTML error message or empty string
 */
function showError($error) {
    return !empty($error) ? "<p class='error-message'>$error</p>" :'';

}

/**
 * Helper function to determine if a form should be displayed as active
 * @param string $formName - The name of the form to check
 * @param string $activeForm - The currently active form
 * @return string - Returns 'active' class if form matches, empty string otherwise
 */
function isActiveForm($formName, $activeForm) {
    return $formName === $activeForm ? 'active' : '';
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Character encoding and responsive design settings -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rolsa Technology</title>
    <!-- Link to main stylesheet -->
    <link rel ="stylesheet" href="style.css">

</head>
<body>
    <!-- Main container holding both login and register forms -->
    <div class="container">
        
        <!-- LOGIN FORM - Displayed by default or when user switches from register form -->
        <div class="form-box <?= isActiveForm('login', $activeForm); ?>" id="login-form">
            <form action="login_register.php" method="post">
                <h2>Login</h2>
                <!-- Display login error if one exists -->
                <?= showError($errors['login']); ?>
                <!-- Email input field -->
                <input type="email" name="email" placeholder="Enter Email" required>
                <!-- Password input field -->
                <input type="password" name="password" placeholder="Enter Password" required>
                <!-- Submit button to process login -->
                <button type="submit" name="Login">Login</button>
                <!-- Link to switch to register form -->
                <p>Don't have an account?<a href="#" onclick="showForm('register-form')">Register</a></p>
                <!-- Link back to home page -->
                <a href= "rolsa.php">Home</a>
            
            </form>
        </div>

        <!-- REGISTRATION FORM - Hidden by default, shown when user clicks "Register" link -->
        <div class="form-box <?= isActiveForm('register', $activeForm); ?>" id="register-form">
            <form action="login_register.php" method="post">
                <h2>Register</h2>
                <!-- Display registration error if one exists -->
                <?= showError($errors['register']); ?>
                <!-- Full name input field -->
                <input type="text" name="name" placeholder="Enter Full Name" required>
                <!-- Email input field -->
                <input type="email" name="email" placeholder="Enter Email" required>
                <!-- Password input field -->
                <input type="password" name="password" placeholder="Enter Password" required>
                <!-- Submit button to process registration -->
                <button type="submit" name="register">Register</button>
                <!-- Link to switch to login form -->
                <p>Already have an account?<a href="#" onclick="showForm('login-form')">Login</a></p>
                <!-- Link back to home page -->
                <a href= "rolsa.php">Home</a>
            
            </form>
        </div>
    </div>

    <!-- JavaScript file for form switching and interactions -->
    <script src="script.js"></script>
</body>
</html>