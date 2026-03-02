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
                    <i class="fas fa-home"></i>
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

        <section class="main1">
            <div class="main1-top">
                <h1>Carbon Footprint Calculater</h1>
                <label for="electricity">Electricity Usage (kWh):</label>
                <input type="number" id="electricity" placeholder="Enter electricity usage" min="0" step="any">

                <label for="fuel">Fuel Usage (kWh):</label>
                <input type="number" id="fuel" placeholder="Enter fuel usage" min="0" step="any">

                <label for="transport">Transport Usage (kwh):</label>
                <input type="number" id="transport" placeholder="Enter transport usage" min="0" step="any">

                <p id="result"></p>

            <div>
            <button onclick="calculateCarbonFootprint()">Calculate</button>
            <button onclick="iReset()">Reset</button>
                
            </div>

            </div>



    <script>
    function calculateCarbonFootprint(){
        try{
            const electricityEmissionFactor=0.5;
            const fuelEmissionFactor=2.3;
            const transportEmissionFactor=0.5;

            const electricityUsage=parseFloat(document.getElementById("electricity").value);
            const fuelUsage=parseFloat(document.getElementById("fuel").value);
            const transportUsage=parseFloat(document.getElementById("transport").value);
                    
            if (isNaN(electricityUsage) || isNaN(fuelUsage) || isNaN(transportUsage)) {
                alert("Please enter valid number!");
                iReset();
                return;
            }
                        
            const electricityEmission=electricityUsage * electricityEmissionFactor;
            const fuelEmission=fuelUsage * fuelEmissionFactor;
            const transportEmission=transportUsage * transportEmissionFactor;

            const totalEmission = electricityEmission + fuelEmission + transportEmission;
            
            document.getElementById("result").innerText =
                "Total Carbon Footprint: " + totalEmission.toFixed(2) + " kg CO2";
                }
                catch (e){
                console.error(e);
                alert("Error calculating Carbon Footprint!");
                }
            }

            function iReset(){
                document.getElementById("electricity").value="";
                document.getElementById("fuel").value="";
                document.getElementById("transport").value="";
                document.getElementById("result").innerText ="";
                document.getElementById("electricity").focus()
            }

       
    </script>


        </section>
    </div>
    
</body>
</html>