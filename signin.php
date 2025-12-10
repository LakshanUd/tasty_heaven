<?php
    session_start();
?>

<?php
    
    if(isset($_SESSION['user_name']))
    {
        echo "<script>
                    alert('You already signed in!!!');
                    window.location.href = 'index.php';
                  </script>";
            exit();
    }
?>

<!DOCTYPE html>

<html>

	<head>
		
		
        <link rel = "stylesheet" href = "./styles/signin.css">

		<title>Tasty Heaven</title>
		<link rel="icon" type="image/png" href="images/head logo.png">
		
	</head>
	
	<body>
	
    <?php include 'header.php'; ?>
		

<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
<div id="head"><h1>Sign In to Your Culinary Journey</h1></div>

<section class="signin-section">
            <h1>Sign In</h1>
            <form action="checksignin.php" method="POST" id="signin-form">
                <div class="input-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder = "Enter your Email here" required>
                </div>
                <div class="input-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder = "Enter your Password here" required>
                </div>
                <input type="submit" id="signin-btn" value="Sign In" class="signin-btn">
            </form>
            <br>
            <p>Don't have an account? <a href="signup.php">Sign up here</a></p>
</section>
	
				
<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
				
<?php include 'footer.php'; ?>
	
	</body>

</html>