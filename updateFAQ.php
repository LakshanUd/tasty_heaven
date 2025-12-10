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
        <h1>Update your Recipe</h1>

       

        <form action="confirmUpdatedFAQ.php?faq_id=<?php echo urlencode($row['faq_id']); ?>"  method="POST" id="update-form">
            <div class="input-group">
                <label for="title">Question</label>
                <input type="text" id="fullname" name="question" value="<?php echo $row['question']?>" required>
            </div>
            <div class="input-group">
                <label for="category">Answer</label>
                <textarea type="text" id="username" name="answer" rows = "20" cols = "147" required><?php echo $row['answer']?></textarea>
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