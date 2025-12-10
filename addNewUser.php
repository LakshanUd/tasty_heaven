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
    if ($_SESSION['user_name'] == 'p')
    {
        echo "<script>
                    alert('You can not add Users!!!');
                    window.location.href = 'pUserDash.php';
                </script>";
            exit();
    }
    if ($_SESSION['user_name'] == 'm')
    {
        echo "<script>
                    alert('You can not add Users!!!');
                    window.location.href = 'CMDash.php';
                </script>";
            exit();
    }
    if ($_SESSION['user_name'] == 'c')
    {
        echo "<script>
                    alert('You can not add Users!!!');
                    window.location.href = 'CHDash.php';
                </script>";
            exit();
    }
    if ($_SESSION['user_name'] == 'r')
    {
        echo "<script>
                    alert('You can not add Users!!!');
                    window.location.href = 'rUserDash.php';
                </script>";
            exit();
    }
?>

<!DOCTYPE html>

<html>

	<head>
		
		
        <link rel = "stylesheet" href = "./styles/addNew.css">
		<title>Tasty Heaven</title>
		<link rel="icon" type="image/png" href="images/head logo.png">
		
	</head>
	
	<body>
	
    <?php include 'header.php'; ?>
		

<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
	
<section class="add-section">
        <h1>Add New User</h1>
        <form action="submitNewUser.php" method="POST" id="addUser-form">
            <div class="input-group">
                <label for="fullname">Full Name</label>
                <input type="text" id="fullname" name="fullname" required>
            </div>
            <div class="input-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required>
            </div>
            <div class="input-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
                <span id="emailMessage" class="validation-message"></span>
            </div>
            <div class="input-group">
                <label for="number">Contact Number</label>
                <input type="tel" id="number" name="number" maxlength="10" minlength="10" required>
                <span id="numberMessage" class="validation-message"></span>
            </div>
            <div class="input-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
                <span id="passwordMessage" class="validation-message"></span>
            </div>
            <div class="input-group">
                <label for="type">User Type</label>
                <select id="select" name="type" style="width: 100%;
                                                 padding: 10px;
                                                 border: 1px solid #ccc;
                                                  border-radius: 5px;" required>
                   <option value = "r">Regular</option>
                   <option value = "p">Premium</option>
                </select>
            </div>
            <input type="submit" id="add-btn" value ="Add" name="addRecipe"> <br><br>
            <button type="button" style="font-weight: normal;" id="cancel-btn" onclick = "window.history.back();">Cancel</button>
            
            <script src="./js/checkAddUser.js" defer></script>
        </form>
        <br>
        </section>
	
				
<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
				
<?php include 'footer.php'; ?>
	
	</body>

</html>