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

    if($row['u_type']== 'p')
    {
        $type = 'Premium User';
    }
    else
    {
        $type = 'Normal User';
    }

?>

<!DOCTYPE html>

<html>

	<head>
		
		
        <link rel = "stylesheet" href = "./styles/view.css">
		<title>Tasty Heaven</title>
		<link rel="icon" type="image/png" href="images/head logo.png">
		
	</head>
	
	<body>
	
    <?php include 'header.php'; ?>
		

<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
	
<section class="content">       
       
    <h4 id="type"><?php echo $type?></h4>
    <hr id="userhr">
    <h2 id="fullname"><?php echo $row['full_name']?></h2>            
    <h4 class="user-details">Username: <span><?php echo $row['username']?></span></h4>
    <h4 class="user-details">Email: <span><?php echo $row['email']?></span></h4>
    <h4 class="user-details">Contact Number: <span><?php echo $row['contact_number']?></span></h4>

    <button type="button" style="font-weight: normal;" id="cancel-btn" onclick = "window.history.back();">Back</button>
</section>
	
				
<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
				
<?php include 'footer.php'; ?>
	
	</body>

</html>