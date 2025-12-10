<?php

	include_once 'config.php';

?>

<?php

$email = trim($_POST['email']);

$query = "SELECT * FROM sign_up WHERE email = '{$email}' LIMIT 1";

$showResult = mysqli_query($conn, $query);

if ($showResult)
{
   if (mysqli_num_rows($showResult) == 1)
   {
      echo "<script>
       alert('Email has already been used!!!');
       window.location.href = 'addNewUser.php';
       </script>";
   }
   else
   {
       
   	$fname = $_POST ["fullname"];
	$uname = $_POST ["username"];
	$em = $_POST ["email"];
    $cno = $_POST ["number"];
	$pw = $_POST ["password"];
	$type = $_POST ["type"];
	
	//insert query execution
	
	$sql = "insert into sign_up (user_id, full_name, username, email, contact_number, password, u_type) 
    values ('', '$fname', '$uname', '$em','$cno', '$pw', '$type')";
	
    
        if (mysqli_query($conn, $sql)) {
            echo "<script>
                    alert('User added!!!');
                    window.location.href = 'ADDash.php';
                  </script>";
            exit();
        } else {
            echo "<script>
                    alert('User not added, Try again!');
                    window.location.href = 'addNewUser.php';
                  </script>";
            exit();
        }
        mysqli_close ($conn);
    }
}
	

?>