<?php
    session_start();
?>

<?php

	include_once 'config.php';

?>



<?php

$id = $_GET['user_id'];

$query = "SELECT * FROM sign_up WHERE user_id = '{$id}' LIMIT 1";

$showResult = mysqli_query($conn, $query);

if ($showResult)
{
          
   	$fname = $_POST ["fullname"];
	$uname = $_POST ["username"];
	$em = $_POST ["email"];
    $cn = $_POST ["number"];
	$type = $_POST ["type"];
	
	//insert query execution
	
	$update = mysqli_query($conn, "UPDATE `sign_up` SET `full_name` = '$fname', `username` = '$uname', `email` = '$em' , `contact_number` = '$cn', `u_type` = '$type' WHERE `sign_up`.`user_id` = '$id';");
	
    
        
            echo "<script>
                    alert('Updated Successful!!!');
                    window.location.href = 'ADDash.php';
                  </script>";
            exit();
       
        mysqli_close ($conn);
}

	

?>