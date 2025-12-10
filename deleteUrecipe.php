<?php
    session_start();
?>

<?php

	include_once 'config.php';

?>

<?php

    if(isset($_GET['recipe_id']))
    {
        $id = $_GET['recipe_id'];
        $delete = mysqli_query($conn, "DELETE FROM user_recipe WHERE `user_recipe`.`recipe_id` = '$id'");
        header('Location: rUserDash.php');
    }  
	

?>