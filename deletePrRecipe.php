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
        $delete = mysqli_query($conn, "DELETE FROM puser_recipe WHERE `puser_recipe`.`recipe_id` = '$id'");
        header('Location: pUserDash.php');
    }  
	

?>