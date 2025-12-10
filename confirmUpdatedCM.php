<?php
    session_start();
?>

<?php

	include_once 'config.php';

?>



<?php

$id = $_GET['cm_id'];

$query = "SELECT * FROM cmanager WHERE cm_id = '{$id}' LIMIT 1";

$showResult = mysqli_query($conn, $query);

if ($showResult)
{
          
   	$name = $_POST ["name"];
	$mail = $_POST ["email"];
	$num = $_POST ["number"];
    $pw = $_POST ["password"];
	
	//insert query execution
	
	$update = mysqli_query($conn, "UPDATE `cmanager` SET `name` = '$name', `email` = '$mail', `contact` = '$num', `password` = '$pw' WHERE `cmanager`.`cm_id` = '$id';");
	
    
        
            echo "<script>
                    alert('Updated Successful!!!');
                    window.location.href = 'ADDash.php';
                  </script>";
            exit();
       
        mysqli_close ($conn);
}

	

?>