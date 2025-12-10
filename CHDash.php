<?php
    session_start();
?>


<?php
    
    if(!isset($_SESSION['user_name']))
    {
        echo "<script>
                    alert('You have to sign in as a Chef first!!!');
                    window.location.href = 'CHsignin.php';
                  </script>";
            exit();
    }
    if ($_SESSION['user_name'] == 'r')
    {
        echo "<script>
                    window.location.href = 'rUserDash.php';
                </script>";
            exit();
    }
    if ($_SESSION['user_name'] == 'p')
    {
        echo "<script>
                    window.location.href = 'pUserDash.php';
                </script>";
            exit();
    }
    if ($_SESSION['user_name'] == 'a')
    {
        echo "<script>
                    window.location.href = 'ADDash.php';
                </script>";
            exit();
    }
    if ($_SESSION['user_name'] == 'm')
    {
        echo "<script>
                    window.location.href = 'CMDash.php';
                </script>";
            exit();
    }
?>

<?php

	include_once 'config.php';

?>

<!DOCTYPE html>

<html>

	<head>
		
		<link rel = "stylesheet" href = "styles/Dash.css"> 
		<title>Tasty Heaven</title>
		<link rel="icon" type="image/png" href="images/head logo.png">
		
	</head>
	
	<body>
	
    <?php include 'header.php'; ?>


<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
	
		<div class="banner">
        <p>Update: Tasty's special! How to make French Fries</p>
    </div>

    <section class="user-dashboard">
            <div class="sidebar">
                <button class="dashNav" id="button1">Dashboard</button><br><br>
                <button class="dashNav" id="button2">Settings</button><br><br>
                <button class="dashNav" id="button3">Log Out</button><br><br>
            </div>

            <div class="content-div" id="div1">
                <div class="user-info">
                    <?php
                        $u_name = $_SESSION['name'];
                        echo"<h2>Hello $u_name</h2>"
                    ?>
                    <p>Welcome to the Chef Dashboard</p>
                </div>
                <div class="controls">
                    <h3>Recipes</h3>
                    <button id="addNewbtn" onclick="window.location.href = 'addNewChefRecipe.php'">Add new Recipe</button>

                    <?php
                        $u_id = $_SESSION['user_id'];
                        $sql = "SELECT * FROM chef_recipe;";
                        $result = mysqli_query($conn, $sql);
                        $resultCheck = mysqli_num_rows($result);

                        if ($resultCheck <= 0)
                        {
                            echo "<h4 style='color:red;'>No any Recipes</h4>";
                        }
                    ?>

                    <table>
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Category</th>
                                <th>Manage</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                            while ($row = mysqli_fetch_assoc($result)) {

                                $title = htmlspecialchars($row['title'], ENT_QUOTES, 'UTF-8');

                                if(mb_strlen($row['title']) > 20)
                                {
                                    $title_short = mb_substr($row['title'], 0, 20) . '...';
                                }
                                else
                                {
                                    $title_short = $title;
                                }

                                $category = htmlspecialchars($row['category'], ENT_QUOTES, 'UTF-8');

                                if(mb_strlen($row['category']) > 20)
                                {
                                    $category_short = mb_substr($row['category'], 0, 20) . '...';
                                }
                                else
                                {
                                    $category_short = $category;
                                }
                            echo "<tr>
                                    <td>{$title_short}</td>
                                    <td>{$category_short}</td>
                                    <td style='text-align:center;'>
                                    <button class='viewbtn' onclick=\"window.location.href ='viewChefRecipe.php?recipe_id=" . urlencode($row['recipe_id']) . "'\">View</button>
                                    <button class='editbtn' onclick=\"window.location.href ='updateChefRecipe.php?recipe_id=" . urlencode($row['recipe_id']) . "'\">Edit</button>
                                    <button class='dltbtn' data-recipe-id='" . $row['recipe_id'] . "'>Delete</button>
                                    </td>
                                </tr>";
}
?>

                        </tbody>
                    </table>
                </div>
            </div>

            <div id="div2" class="content-div">
                <h2>This Page under maintainance</h2>
                <p>If you want to change your details.. please contact our admin through Contact Us page</p>
                <button id="contactus" onclick="window.location.href = 'contactus.php'">Contact Us</button>
            </div>

            <div id="div3" class="content-div">
                <h2>Confirm Sign Out?</h2>
                <p>Please verify your sign out by click confirm</p>
                <button id="confirmbtn" onclick="window.location.href = 'signout.php'">Confirm</button>
                <button id="cancelbtn" onclick="window.location.href = 'CHDash.php'">Cancel</button>
            </div>

    <div id="popupOverlay" class="overlay">
        <div class="popup">
            <h2>Are you sure you want to delete this item?</h2>
            <div class="popup-buttons">
                <button id="confirmDelete">Yes, Delete</button>
                <button id="cancelDelete">Cancel</button>
            </div>
        </div>
    </div>
            <script>
              const userName = <?php echo json_encode($_SESSION['user_name']); ?>;
            </script>            
            <script src="./js/userDash.js"></script>
            <script src="./js/confirmDelete.js"></script>
        </section>
	
				
<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
				
<?php include 'footer.php'; ?>
	
	</body>

</html>