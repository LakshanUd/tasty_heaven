<?php
    session_start();

    if(isset($_SESSION['user_name']))
    {
        $utype = $_SESSION['user_name'];
    }
    else
    {
        $utype = 'n';
    }
?>

<?php

include_once 'config.php';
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
                    alert('This Content Only Availble for Premium Users!!!');
                    window.location.href = 'category.php';
                </script>";
            exit();
    }
?>

<?php if(isset($_GET['recipe_id']))
    {
        $id = $_GET['recipe_id'];
        $result = mysqli_query($conn, "SELECT * FROM chef_recipe WHERE `recipe_id` = '$id'");
        $row = mysqli_fetch_assoc($result);

        $uid= $_SESSION['user_id'];

        $result2 = mysqli_query($conn, "SELECT * FROM cmanager WHERE `cm_id` = '$uid'");
        $row2 = mysqli_fetch_assoc($result2);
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
       
                <h3><?php echo $row['category']?></h3>
                <img id="cImg" src="uploads/<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['title']); ?>">
                <h1><?php echo $row['title']?></h1>                
                <h3><?php echo $row['date']?></h3>
                <hr>
                <p class="para"><?php echo nl2br(htmlspecialchars($row['description'])); ?></p>

                <button type="button" style="font-weight: normal;" id="cancel-btn" onclick = "window.history.back();">Back
                </button>
</section>
	
				
<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
				
<?php include 'footer.php'; ?>
	
	</body>

</html>