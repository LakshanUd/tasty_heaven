<?php
    session_start();
?>

<?php

include_once 'config.php';
?>

<?php if(isset($_GET['chef_id']))
    {
        $id = $_GET['chef_id'];
        $result = mysqli_query($conn, "SELECT * FROM chef WHERE `chef_id` = '$id'");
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
        <h1>Update Chef info</h1>

       

        <form action="confirmUpdatedCH.php?chef_id=<?php echo urlencode($row['chef_id']); ?>"  method="POST" id="update-form">
            <div class="input-group">
                <label for="title">Name</label>
                <input type="text" id="fullname" name="name" value="<?php echo $row['name']?>" required>
            </div>
            <div class="input-group">
                <label for="email">Email</label>
                <input type="text" id="username" name="email" value="<?php echo $row['email']?>" required>
            </div>
            <div class="input-group">
                <label for="number">Contact Number</label>
                <input type="text" id="username" name="number" value="<?php echo $row['contact']?>" required>
            </div>
            <div class="input-group">
                <label for="password">Password</label>
                <input type="text" id="username" name="password" value="<?php echo $row['password']?>" required>
            </div>

            <input type="submit" id="update-btn" value ="Update" name="upDateStaff"> <br><br>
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