<!DOCTYPE html>

<html>

	<head>
		
		<link rel = "stylesheet" href = "styles/headNfooter.css"> 
		<title>Tasty Heaven</title>
		<link rel="icon" type="image/png" href="images/head logo.png">
		
	</head>
	
	<body>
	


	<header>
        <div class="headersection">
            <div class = "divsection">
                <a href="index.php"><img class="logo" src="images/header.png" alt="logo"></a>
            </div>

            <div class = "divsection">
                <ul class="ul_a">
                    <li class="li"><a href="index.php">Home</a></li>
                    <li class="li"><a href="category.php">Categories</a></li>
                    <li class="li"><a href="faq.php">FAQs</a></li>
                    <li class="li"><a href="terms.php">Terms & Conditions</a></li>
                    <li class="li"><a href="aboutus.php">About Us</a></li>
                    <li class="li"><a href="contactus.php">Contact Us</a></li>
                </ul>
            </div>

			<div class = "buttonsection">
            <?php
            
			if(isset($_SESSION['user_name']))
            {
                echo"

                   <div class = 'header'>

			<div class='btn'>
			<button id='btn1'  type = 'button' onclick = \"window.location.href = 'rUserDash.php';\">Dashboard</button>
			<button id='btn2'  type = 'button' onclick = \"confirmSignOut();\">Sign out</button>
			</div>
		    </div>
            
            "; 
            }
            else
            {
                echo"

                   <div class = 'header'>

			<div class='btn'>
			<button id='btn1'  type = 'button' onclick = \"window.location.href = 'signin.php';\">Sign in</button>
			<button id='btn2'  type = 'button' onclick = \"window.location.href = 'signup.php';\">Sign up</button>
			</div>
		    </div>
            
            ";

            }
            ?>
			</div>
        </div>
        <script src="./js/confirmSignOut.js"></script>
    </header>
		
	</body>

</html>