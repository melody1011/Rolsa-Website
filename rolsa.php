<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Meta tags for character encoding and responsive design -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rolsa Technology</title>
    <!-- Font Awesome icons for UI elements -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <!-- Main stylesheet -->
    <link rel="stylesheet" href="rolsa.css">
    <!-- Simple cookie banner styles -->
    <style>
    /* Minimal cookie banner */
    #cookie-banner{position:fixed;left:1rem;right:1rem;bottom:1rem;background:rgba(0,0,0,0.86);color:#fff;padding:12px 16px;border-radius:8px;display:flex;align-items:center;justify-content:space-between;gap:1rem;z-index:2000;box-shadow:0 6px 18px rgba(0,0,0,0.2);}
    #cookie-banner .cb-message{flex:1;font-size:1rem;}
    #cookie-banner .cb-actions{display:flex;gap:.5rem;align-items:center;}
    .cb-btn{background:#00BB32;color:#fff;border:none;padding:.6rem .9rem;border-radius:5px;cursor:pointer;font-weight:600}
    .cb-link{background:transparent;color:#fff;border:1px solid rgba(255,255,255,0.2);padding:.45rem .75rem;border-radius:5px;text-decoration:none}
    @media (max-width:600px){#cookie-banner{flex-direction:column;align-items:stretch;text-align:center;} .cb-actions{justify-content:center}}
    </style>
</head>
<body>


<!-- NAVIGATION HEADER - Contains logo, menu navigation, and user icons -->
<header>

    <!-- Checkbox toggle for mobile menu (hidden by default) -->
    <input type="checkbox" name="" id="toggler">
    <!-- Hamburger menu icon (only visible on mobile) -->
    <label for="toggler" class="fas fa-bars"></label>
    <!-- Logo/Brand link -->
    <a href="#" class="logo"><img src="logo.png"></a>

    <!-- Main navigation menu -->
    <nav class="navbar">
        <a href="rolsa.php">Home</a>
        <!-- Products dropdown menu -->
        <div class="dropdown">
            <a href="#">Products</a>
            <div class="dropdown-content">
                <a href="solarproduct.php">Solar Panels</a></br>
                <a href="evproduct.php">EV Chargers</a></br>
                <a href="smartproduct.php">Smart home energy tech</a>
            </div>
        </div>
        <a href="services.php">Services</a>
    </nav>

    <!-- User action icons (shopping cart and profile) -->
    <div class="icons">
        <a href="#" class="fas fa-shopping-cart"></a>
        <a href="index.php" class="fas fa-user"></a>
    </div>
</header>


<!-- HERO SECTION - Welcome message with call-to-action button -->
<section class="home" id="home">

    <div class="content">
        <h3>Welcome to Rolsa Technology</h3>
        <p>Your trusted partner in innovative tech solutions.</p>
        <a href="index.php" class="btn">Sign up!</a>
    </div>
</section>

<!-- RESOURCES SECTION - Displays three resource categories with descriptions -->
<section class="resources">

    <!--  Solar Panels -->
    <div class="resources-col">
        <img src="solarpanel.jpg">
        <h3>Solar Panels</h3>
        <p>Description of solar panels</p>
        <a href="solarresource.php" class="btn">Learn More</a>
    </div>
    
    <!--  EV Chargers -->
    <div class="resources-col">
        <img src="EVresources.webp">
        <h3>EV Chargers</h3>
        <p>Description of EV charger</p>
        <a href="EVresource.php" class="btn">Learn More</a>
    </div>
    
    <!-- Smart Home Energy Technology -->
    <div class="resources-col">
        <img src="smartresources.webp">
        <h3>Smart home energy technology</h3>
        <p>Description smart home energy tech</p>
        <a href="smartresource.php" class="btn">Learn More</a>
    </div>
</section>


<!-- CUSTOMER REVIEWS SECTION - Displays customer testimonials -->
<section class="review">

    <!-- Review Testimonial 1 -->
    <div class="review-col">
        <img src="review1.png">
    </div>
    
    <!-- Review Testimonial 2 -->
    <div class="review-col">
        <img src="review2.png">
    </div>
    
    <!-- Review Testimonial 3 -->
    <div class="review-col">
        <img src="review3.png">
    </div>
</section>


<!-- FOOTER SECTION - Contains links, locations, and contact information -->

<section class="footer">
    <!-- Footer navigation and info boxes -->
    <div class="box-container">
        <!-- Quick Navigation Links -->
        <div class="box">
            <h3>Quick Links</h3>
            <a href="rolsa.php">Home</a>
            <a href="#">Products</a>
            <a href="services.php">Services</a> 
        </div>

        <!-- Account and Legal Links -->
        <div class="box">
            <h3>Extra Links</h3>
            <a href="index.php">My Account</a>
            <a href="#">My Order</a>
            <a href="#">Terms & Conditions</a>
            <a href="#">Cookies Policy</a>
        </div>

        <!-- Store Locations -->
        <div class="box">
            <h3>Locations</h3>
            <a href="#">London</a>
            <a href="#">Birmingham</a>
            <a href="#">Leeds</a> 
        </div>

        <!-- Contact Details -->
        <div class="box">
            <h3>Contact Information</h3>
            <a href="#">+44 7639 293194</a>
            <a href="#">rolsatech@gmail.com</a>
            <a href="#">Instagram/Facebook: @rolsatechUK</a>
        </div>


    </div>  
    
    <!-- Copyright notice -->
    <div class="credit"> created by Rolsa Technologies | All Right Reserved</div>
</section>

<!-- COOKIE POLICY BANNER (simple, minimal) -->
<div id="cookie-banner" aria-live="polite" role="dialog" style="display:none">
  <div class="cb-message">We use cookies to improve your experience. By continuing you agree to our <a href="#" class="cb-link" style="color:#fff;text-decoration:underline;">Cookies Policy</a>.</div>
  <div class="cb-actions">
    <button id="cookie-accept" class="cb-btn">Accept</button>
  </div>
</div>
<script>
(function(){
  function showBanner(){document.getElementById('cookie-banner').style.display='flex';}
  function hideBanner(){document.getElementById('cookie-banner').style.display='none';}
  document.addEventListener('DOMContentLoaded', function(){
    // Always show the banner on page load
    showBanner();
    // Accept only hides the banner for the current page view (no persistence)
    document.getElementById('cookie-accept').addEventListener('click', function(){ hideBanner(); });
  });
})();
</script>

</body>
</html>