<?php
    session_start();
?>

<!DOCTYPE html>

<html>

	<head>
		
		<link rel = "stylesheet" href = "./styles/packages.css">
		<title>Tasty Heaven</title>
		<link rel="icon" type="image/png" href="images/head logo.png">
		
	</head>
	
	<body>
	
    <?php include 'header.php'; ?>


<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
	
<div id ="conDiv1">
	    <h1 id="contactH1">Packages</h1>
	    <h2 id="contactSlogan">Upgrade your cooking with our exclusive packages</h2>
</div>


    <!-- Premium Section -->
    <section class="premium">
        <h3>Our Plans</h3>
        <p>Select a plan to see more details.</p>

        <div class="plans">
            <!-- Free Plan -->
            <div class="plan free-plan" style="text-align: center;">
                <h4>Free</h4>
                <button class="details-btn">Details</button>
                <h4>$0.00</h4>
                <div class="plan-details">                    
                    <ul>
                        <li>Access Free Articles</li><br>
                        <li>24/7 support</li>
                    </ul>
                    <button onclick="window.location.href = 'index.php'">Continue</button>
                </div>
            </div>


            <!-- Premium Plan -->
            <div class="plan premium-plan">
                <h4>Premium</h4>
                <button class="details-btn">Details</button>
                <h4>$10 <span>/month</span></h4>
                <div class="plan-details">                    
                    <ul>
                        <li>Access Premium Articles</li>
                        <li>Ask Directly from Chef</li>
                        <li>Video Consultation</li>
                        <li>Customize Interface</li>
                        <li>Directly Connect with Us</li>
                    </ul>
                    <button onclick="window.location.href='payment.php'">Start 7-Day Trial</button>
                </div>
            </div>
        </div>
    </section>

    <script src="js/packages.js"></script>	
	
				
<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
				
<?php include 'footer.php'; ?>
	
	</body>

</html>