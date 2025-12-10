<?php
    session_start();
?>

<?php

	include_once 'config.php';

?>



<?php

$id = $_GET['recipe_id'];

$query = "SELECT * FROM user_recipe WHERE recipe_id = '{$id}' LIMIT 1";

$showResult = mysqli_query($conn, $query);

if ($showResult)
{
          
   	$title = $_POST ["title"];
	$cat = $_POST ["category"];
	$des = $_POST ["description"];
    $date = date('Y-m-d');
	
	//insert query execution
	
	$update = mysqli_query($conn, "UPDATE `user_recipe` SET `Title` = '$title', `category` = '$cat', `description` = '$des', `date` = '$date' WHERE `recipe_id` = '$id';");
	
    
        
            echo "<script>
                    alert('Updated Successful!!!');
                    window.location.href = 'rUserDash.php';
                  </script>";
            exit();
       
        mysqli_close ($conn);
}

	

?>