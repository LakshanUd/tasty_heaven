<?php
    session_start();
?>

<?php

	include_once 'config.php';

?>

<?php

    if(isset($_GET['faq_id']))
    {
        $id = $_GET['faq_id'];
        $delete = mysqli_query($conn, "DELETE FROM faq WHERE `faq`.`faq_id` = '$id'");
        header('Location: CMDash.php');
    }  
	

?>