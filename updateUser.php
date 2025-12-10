<?php
    session_start();
?>

<?php

include_once 'config.php';
?>

<?php if(isset($_GET['user_id']))
    {
        $id = $_GET['user_id'];
        $result = mysqli_query($conn, "SELECT * FROM sign_up WHERE `user_id` = '$id'");
        $row = mysqli_fetch_assoc($result);
    }


?>

<!DOCTYPE html>

<html>

	<head>
		
		
        <link rel = "stylesheet" href = "./styles/update.css">
        <script src = "./js/checkSignup.js"></script>
		<title>Tasty Heaven</title>
		<link rel="icon" type="image/png" href="images/head logo.png">
		
	</head>
	
	<body>
	
    <?php include 'header.php'; ?>
		

<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
	
<section class="update-section">
        <h1>Update User Details</h1>

       

        <form action="confirmUpdatedUser.php?user_id=<?php echo urlencode($row['user_id']); ?>"  method="POST" id="signup-form">
            <div class="input-group">
                <label for="title">Full Name</label>
                <input type="text" id="fullname" name="fullname" value="<?php echo $row['full_name']?>" required>
            </div>
            <div class="input-group">
                <label for="category">Username</label>
                <input type="text" id="username" name="username" value="<?php echo $row['username']?>" required>
            </div>
            <div class="input-group">
                <label for="description">Email</label>
                <input type="text" id="username" name="email" value="<?php echo $row['email']?>" required>
            </div>
            <div class="input-group">
                <label for="description">Contact Number</label>
                <input type="text" id="username" name="number" value="<?php echo $row['contact_number']?>" required>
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
            <input type="submit" id="update-btn" value ="Update" name="addRecipe"> <br><br>
            <button type="button" style="font-weight: normal;" id="cancel-btn" onclick = "window.history.back();">Cancel</button>
            
        
        </form>
        <br>
        </section>
	
				
<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
				
<?php include 'footer.php'; ?>
	
	</body>

</html>