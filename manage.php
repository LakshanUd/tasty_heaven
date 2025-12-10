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
		
		<link rel = "stylesheet" href = "./styles/manages.css">
		<title>Tasty Heaven</title>
		<link rel="icon" type="image/png" href="images/head logo.png">
		
	</head>
	
	<body>
	
    <?php include 'header.php'; ?>


<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
<div id ="conDiv1">
	    <h1 id="contactH1">Sign in as a Manager</h1>
	    <h2 id="contactSlogan">Access your management dashboard securely</h2>
</div>

    <section class="buttons">
        <button id="btn1" onclick = "window.location.href = 'CMsignin.php'">Content Manager</button> <br> <br>
        <button id="btn1" onclick = "window.location.href = 'CHsignin.php'">Chef</button> <br> <br>
        <button id="btn1" onclick = "window.location.href = 'ADsignin.php'">Administrator</button> 
    </section>
	
				
<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
				
<?php include 'footer.php'; ?>
	
	</body>

</html>