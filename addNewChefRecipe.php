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
                    alert('You can not add special recipes!!!');
                    window.location.href = 'rUserDash.php';
                </script>";
            exit();
    }
    if ($_SESSION['user_name'] == 'p')
    {
        echo "<script>
                    alert('You can not add special recipes!!!');
                    window.location.href = 'pUserDash.php';
                </script>";
            exit();
    }
    if ($_SESSION['user_name'] == 'm')
    {
        echo "<script>
                    alert('You can not add special recipes!!!');
                    window.location.href = 'CMDash.php';
                </script>";
            exit();
    }
    if ($_SESSION['user_name'] == 'a')
    {
        echo "<script>
                    alert('You can not add special recipes!!!');
                    window.location.href = 'ADDash.php';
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
        <h1>Add New Recipe</h1>
        <form action="submitChefRecipe.php" method="POST" id="signup-form" enctype="multipart/form-data">
            <div class="input-group">
                <label for="title">Title</label>
                <input type="text" id="fullname" name="title" required>
                <span id="titleMessage" class="validation-message"></span>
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
            <div class="input-group">
                <label for="description">Description</label>
                <textarea type="text" id="username" name="description" rows = "20" cols = "147" required></textarea>
            </div>
            <div class="input-group">
                <label for="recipeImage">Recipe Image</label>
                <input type="file" id="recipeImage" name="recipeImage" accept="image/*" required>
                <span id="imageMessage" class="validation-message"></span>
            </div>

            <input type="submit" id="add-btn" value ="Add" name="addRecipe"> <br><br>
            <button style="font-weight: normal;" id="cancel-btn" onclick = "window.history.back();">Cancel</button>
            <script src = "./js/checkAddNew.js"></script>

        </form>
        <br>

        
        </section>
	
				
<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
				
<?php include 'footer.php'; ?>
	
	</body>

</html>