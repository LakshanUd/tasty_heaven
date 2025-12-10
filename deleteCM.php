<?php
    session_start();
?>

<?php

	include_once 'config.php';

?>

<?php

    if(isset($_GET['cm_id']))
    {
        $id = $_GET['cm_id'];
        $delete = mysqli_query($conn, "DELETE FROM cmanager WHERE `cmanager`.`cm_id` = '$id'");
        echo "<script>
                    alert('Staff Member Deleted!!!');
                    window.location.href = 'ADDash.php';
                  </script>";
            exit();
    }  
	

?>