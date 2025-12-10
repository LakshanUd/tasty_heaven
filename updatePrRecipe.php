<?php
    session_start();
?>

<?php

include_once 'config.php';
?>

<?php if(isset($_GET['recipe_id']))
    {
        $id = $_GET['recipe_id'];
        $result = mysqli_query($conn, "SELECT * FROM puser_recipe WHERE `recipe_id` = '$id'");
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

        <form action="confirmUpdatedPrRecipe.php?recipe_id=<?php echo urlencode($row['recipe_id']); ?>"  method="POST" id="update-form">
            <div class="input-group">
                <label for="title">Title</label>
                <input type="text" id="fullname" name="title" value="<?php echo $row['title']?>" required>
            </div>
            <div class="input-group">
                <label for="category">Category</label>
                <input type="text" id="username" name="category" value="<?php echo $row['category']?>" required>
            </div>
            <div class="input-group">
                <label for="category">Category</label>
                <select id="select" name="category" style="width: 100%;
                                                 padding: 10px;
                                                 border: 1px solid #ccc;
                                                  border-radius: 5px;" required>
                   <option value = "Breakfast recipes">Breakfast recipes</option>
                   <option value = "Lunch recipes">Lunch recipes</option>
                   <option value = "Dinner recipes">Dinner recipes</option>
                   <option value = "Appetizer recipes">Appetizer recipes</option>
                   <option value = "Salad recipes">Salad recipes</option>
                   <option value = "Main-course recipes">Main-course recipes</option>
                   <option value = "Side-dish recipes">Side-dish recipes</option>
                   <option value = "Baked-goods recipes">Baked-goods recipes</option>
                   <option value = "Dessert recipes">Dessert recipes</option>
                   <option value = "Soup recipes">Soup recipes</option>
                   <option value = "Holiday recipes">Holiday recipes</option>
                   <option value = "Vegetarian Dishes">Vegetarian Dishes</option>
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