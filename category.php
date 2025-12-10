<?php
    session_start();

	include_once 'config.php';

    // Retrieve user recipes
    $userRecipes = $conn->query("SELECT recipe_id, title, image FROM user_recipe");

    // Retrieve premium user recipes
    $puserRecipes = $conn->query("SELECT recipe_id, title, image FROM puser_recipe");

    // Retrieve chef recipes
    $chefRecipes = $conn->query("SELECT recipe_id, title, image FROM chef_recipe");


?>

<!DOCTYPE html>

<html>

	<head>
		
		<link rel = "stylesheet" href = "./styles/category.css">
		<title>Tasty Heaven</title>
		<link rel="icon" type="image/png" href="images/head logo.png">
		
	</head>
	
	<body>
	
    <?php include 'header.php'; ?>


<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
	
<div class="recipe-page">
    <div id ="conDiv1">
	    <h1 id="contactH1">Categories</h1>
	    <h2 id="contactSlogan">Find Your Favorite Cooking Topics</h2>
    </div>
	<h3 id = "des">At Tasty Heaven, we believe that great cooking starts with the right resources. 
        Our Categories page is designed to help you navigate through a vast array of  
        culinary content tailored to your interests and skill levels. From delectable  
        recipes that span various cuisines and dietary preferences to insightful 
        cooking tips that enhance your techniques, we've got you covered. Our video 
        tutorials provide step-by-step guidance for mastering complex dishes, 
        while our chef consultations offer personalized advice to help you achieve 
        your culinary goals. Additionally, our interactive sessions and meal plans 
        ensure that you have all the tools you need to create delicious and nutritious 
        meals effortlessly. Explore our categories today and unlock the full potential 
        of your cooking prowess.</h3>

    <!-- User Recipes Section -->
    <section class="recipe-section">
		<div class="recipeTitle"><h2>User Recipes</h2></div>
        <hr>
        <div class="recipe-list">
        <?php
        if ($userRecipes->num_rows > 0) {
            while ($row = $userRecipes->fetch_assoc()) {
                echo '
                <div class="recipe-item">
                    <a href="viewRecipe.php?recipe_id=' . $row['recipe_id'] . '&table=user_recipe">
                        <img src="uploads/' . htmlspecialchars($row['image']) . '" alt="' . htmlspecialchars($row['title']) . '">
                        <h3>' . htmlspecialchars(substr($row['title'], 0, 10)) . '</h3>
                    </a>
                </div>';
            }
        } else {
            echo '<p>No user recipes found.</p>';
        }
        ?>
        </div>
    </section>

    <!-- Premium User Recipes Section -->
    <section class="recipe-section">
		<div class="recipeTitle"><h2>Premium User Recipes</h2></div>
        <hr>
        <div class="recipe-list">
        <?php
        if ($puserRecipes->num_rows > 0) {
            while ($row = $puserRecipes->fetch_assoc()) {
                echo '
                <div class="recipe-item">
                    <a href="viewPrRecipe.php?recipe_id=' . $row['recipe_id'] . '&table=puser_recipe">
                        <img src="uploads/' . htmlspecialchars($row['image']) . '" alt="' . htmlspecialchars($row['title']) . '">
                        <h3>' . htmlspecialchars(substr($row['title'], 0, 10)) . '</h3>
                    </a>
                </div>';
            }
        } else {
            echo '<p>No premium user recipes found.</p>';
        }
        ?>
        </div>
    </section>

    <!-- Chef Recipes Section -->
    <section class="recipe-section" id = "chefsec">
		<div class="recipeTitle"><h2>Chef Recipes</h2></div>
        <hr>
        <div class="recipe-list">
        <?php
        if ($chefRecipes->num_rows > 0) {
            while ($row = $chefRecipes->fetch_assoc()) {
                echo '
                <div class="recipe-item">
                    <a href="viewChefRecipe.php?recipe_id=' . $row['recipe_id'] . '&table=chef_recipe">
                        <img src="uploads/' . htmlspecialchars($row['image']) . '" alt="' . htmlspecialchars($row['title']) . '">
                        <h3>' . htmlspecialchars(substr($row['title'], 0, 10)) . '</h3>
                    </a>
                </div>';
            }
        } else {
            echo '<p>No chef recipes found.</p>';
        }
        ?>
        </div>
    </section>

</div>

		
	
				
<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
				
<?php include 'footer.php'; ?>
	
	</body>

</html>