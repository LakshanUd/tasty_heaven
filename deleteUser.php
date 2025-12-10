<?php
    session_start();
?>

<?php

	include_once 'config.php';

?>

<?php

    if(isset($_GET['user_id']))
    {
        $id = $_GET['user_id'];
        $delete = mysqli_query($conn, "DELETE FROM sign_up WHERE `sign_up`.`user_id` = '$id'");
        echo "<script>
                    alert('User Deleted!!!');
                    window.location.href = 'ADDash.php';
                  </script>";
            exit();
    }  
	

?>