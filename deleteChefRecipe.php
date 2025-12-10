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
        $delete = mysqli_query($conn, "DELETE FROM chef_recipe WHERE `chef_recipe`.`recipe_id` = '$id'");
        header('Location: CHDash.php');
    }  
	

?>