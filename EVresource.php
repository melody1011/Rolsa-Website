<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rolsa Technology</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <link rel="stylesheet" href="resource.css">
</head>
<body>


<!--Header section starts-->
<header>

    <input type="checkbox" name="" id="toggler">
    <label for="toggler" class="fas fa-bars"></label>
    <a href="#" class="logo"><img src="logo.png"></a>

    <nav class="navbar">
        <a href="rolsa.php">Home</a>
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

    <div class="icons">
        <a href="#" class="fas fa-shopping-cart"></a>
        <a href="index.php" class="fas fa-user"></a>
    </div>
</header>

<!--solar resource section -->

<section class="about" id="about">

    <h1 class="heading"><span>Solar Panel</span> Information</h1>

    <div class="row">

        <div class="pic-container">
            <img src="evresource.webp"></img>
        </div>

        <div class="content">
            <h3>EV Charger Stations</h3>
            <p>They provide convenient and cost-effective way to charge eletric vehicles at home, especially when using cheaper off=peak electricity. </br> Dedicated EV chargers are weatherproof and designed to handle the higher loads of an electric vehicle, making them safer than using a standard three-pin plug.</p>
            <a href="evproduct.php" class="btn">Purchase Now</a>
    </div>
</section>


<section class="footer">
    <div class="box-container">
        <div class="box">
            <h3>Quick Links</h3>
            <a href="rolsa.php">Home</a>
            <a href="solarproduct.php">Products</a>
            <a href="services.php">Services</a> 
        </div>

        <div class="box">
            <h3>Extra Links</h3>
            <a href="index.php">My Account</a>
            <a href="#">My Order</a>
            <a href="#">Terms & Conditions</a>
            <a href="#">Cookies Policy</a>
        </div>

        <div class="box">
            <h3>Locations</h3>
            <a href="#">London</a>
            <a href="#">Birmingham</a>
            <a href="#">Leeds</a> 
        </div>

        <div class="box">
            <h3>Contact Information</h3>
            <a href="#">+44 7639 293194</a>
            <a href="#">rolsatech@gmail.com</a>
            <a href="#">Instagram/Facebook: @rolsatechUK</a>
        </div>


    </div>  
    
    <div class="credit"> created by Rolsa Technologies | All Right Reserved </div>

</section>


</body>
</html>