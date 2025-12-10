<?php
    session_start();
?>

<?php

include_once 'config.php';
?>

<?php if(isset($_GET['faq_id']))
    {
        $id = $_GET['faq_id'];
        $result = mysqli_query($conn, "SELECT * FROM faq WHERE `faq_id` = '$id'");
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
       
                <h1><?php echo $row['question']?></h1>                
                <h3><?php echo $row2['name']?></h3>
                <hr>
                <p class="para"><?php echo nl2br(htmlspecialchars($row['answer'])); ?></p>

                <button type="button" style="font-weight: normal;" id="cancel-btn" onclick = "window.history.back();">Back</button>
</section>
	
				
<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
				
<?php include 'footer.php'; ?>
	
	</body>

</html>