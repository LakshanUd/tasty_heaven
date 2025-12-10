<?php
    session_start();
?>

<?php
    
    if(!isset($_SESSION['user_name']))
    {
        echo "<script>
                    alert('You have to sign in first!!!');
                    window.location.href = 'signin.php';
                  </script>";
            exit();
    }
    if ($_SESSION['user_name'] == 'r')
    {
        echo "<script>
                    alert('You can not add FAQs!!!');
                    window.location.href = 'rUserDash.php';
                </script>";
            exit();
    }
    if ($_SESSION['user_name'] == 'p')
    {
        echo "<script>
                    alert('You can not add FAQs!!!');
                    window.location.href = 'pUserDash.php';
                </script>";
            exit();
    }
    if ($_SESSION['user_name'] == 'c')
    {
        echo "<script>
                    alert('You can not add FAQs!!!');
                    window.location.href = 'CHDash.php';
                </script>";
            exit();
    }
    if ($_SESSION['user_name'] == 'a')
    {
        echo "<script>
                    alert('You can not add FAQs!!!');
                    window.location.href = 'ADDash.php';
                </script>";
            exit();
    }
?>

<!DOCTYPE html>

<html>

	<head>
		
		
        <link rel = "stylesheet" href = "./styles/addNew.css">
        <script src = "./js/checkSignup.js"></script>
		<title>Tasty Heaven</title>
		<link rel="icon" type="image/png" href="images/head logo.png">
		
	</head>
	
	<body>
	
    <?php include 'header.php'; ?>
		

<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
	
<section class="add-section">
        <h1>Add New FAQ</h1>
        <form action="submitFAQ.php" method="POST" id="faq-form">
            <div class="input-group">
                <label for="question">Question</label>
                <input type="text" id="fullname" name="question" maxlength="55" required>
            </div>
            <div class="input-group">
                <label for="answer">Answer</label>
                <textarea type="text" id="username" name="answer" rows = "20" cols = "147" required></textarea>
            </div>
            
            <input type="submit" id="add-btn" value ="Add" name="addRecipe"> <br><br>
            <button style="font-weight: normal;" id="cancel-btn" onclick = "window.history.back();">Cancel</button>
            

        </form>
        <br>
        </section>
	
				
<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
				
<?php include 'footer.php'; ?>
	
	</body>

</html>