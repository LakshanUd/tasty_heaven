<?php

	include_once 'config.php';

?>

<?php

$email = trim($_POST['email']);

$query = "SELECT * FROM cmanager WHERE email = '{$email}' LIMIT 1";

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
       
   	$name = $_POST ["name"];
	$em = $_POST ["email"];
    $cno = $_POST ["number"];
	$pw = $_POST ["password"];
	$type = "m";
	
	//insert query execution
	
	$sql = "insert into cmanager (cm_id, name, email, contact, password, u_type) 
    values ('', '$name', '$em','$cno', '$pw', '$type')";
	
    
        if (mysqli_query($conn, $sql)) {
            echo "<script>
                    alert('CM Details added!!!');
                    window.location.href = 'ADDash.php';
                  </script>";
            exit();
        } else {
            echo "<script>
                    alert('Details not added, Try again!');
                    window.location.href = 'addNewCH.php';
                  </script>";
            exit();
        }
        mysqli_close ($conn);
    }
}
	

?>