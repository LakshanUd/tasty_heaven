<?php
    session_start();
?>

<!DOCTYPE html>

<html>

	<head>
		
		<link rel = "stylesheet" href = "styles/contactus.css">
		<title>Tasty Heaven</title>
		<link rel="icon" type="image/png" href="images/head logo.png">
		
	</head>
	
	<body>
	
    <?php include 'header.php'; ?>


<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
	
<div id ="conDiv1">
	<h1 id="contactH1">Contact Us</h1>
	<h2 id="contactSlogan">Contact Us for Any Inquiries</h2>
</div>

<div id="cMain">
		
<div id="contactDiv2">
	<h2>Get in Touch with Tasty Heaven</h2>
	<p>At Tasty Heaven, we value every interaction and strive to provide exceptional support to our culinary community. 
		Whether you have a question about our premium plans, need assistance with a recipe, or simply want to share your 
		cooking successes, our dedicated team is here to help. Reach out to us through the form below, and we'll ensure your 
		inquiry is addressed promptly and thoughtfully. Additionally, you can connect with us via our social media channels 
		or email for more personalized assistance. Your feedback and suggestions are invaluable in helping us enhance your 
		culinary journey. Let’s make your experience with Tasty Heaven as delightful as the dishes you create!</p>

		<div class="iconNtext">
			<div class="inner">
				<img src="images/call.png">
				<h4><span style="font-size:larger;">Call</span> <br>+94 123 4567</h4>
			</div>
			<div class="inner">
				<img src="images/mail.png">
				<h4><span style="font-size:larger;">Mail</span> <br>info@tastyheaven.com</h4>
			</div>
			<div class="inner">
				<img src="images/location.png">
				<h4><span style="font-size:larger;">Address</span> <br>9493 Airport St. Santa Ana, CA 92703</h4>
			</div>
		</div>
</div>

	<div id="cForm">
	<form action="submitQuestion.php" method="POST" class="contactF">
		<label>Name</label> <br>
		<input type="text" name = "name" placeholder="Enter your name" required> <br><br>
		<label>Contact Number</label> <br>
		<input type="tel" id="contactNumber" name = "number" placeholder="+94 123 4567" minlength="10" maxlength="10" pattern="\d{10}" title="Please enter a 10-digit phone number" required> <br><br>
		<label>Email</label> <br>
		<input type="email" name = "email" placeholder="abc@email.com" required> <br><br>
		<label>Question</label> <br>
		<textarea id = "question" name = "question" rows = "8" cols = "50"></textarea> <br><br>
		<input id="formSubmit"	type="submit" value="Submit">
	</form>
	</div>
</div>

<script src="./js/contactus.js"></script>

<img	id="map" src="./images/map.JPG" alt="map">

	
				
<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
				
<?php include 'footer.php'; ?>
	
	</body>

</html>