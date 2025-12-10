<?php
    session_start();
?>

<?php

	include_once 'config.php';

?>

<?php

    if(isset($_GET['chef_id']))
    {
        $id = $_GET['chef_id'];
        $delete = mysqli_query($conn, "DELETE FROM chef WHERE `chef`.`chef_id` = '$id'");
        echo "<script>
                    alert('Staff Member Deleted!!!');
                    window.location.href = 'ADDash.php';
                  </script>";
            exit();
    }  
	

?>