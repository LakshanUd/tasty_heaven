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
       window.location.href = 'signup.php';
       </script>";
   }
   else
   {
       
   	$name = $_POST ["fullname"];
	$uname = $_POST ["username"];
	$uemail = $_POST ["email"];
	$contact = $_POST ["contact"];
    $pw = $_POST ["password"];
	
	//insert query execution
	
	$sql = "insert into sign_up (user_id, full_name, username, email, contact_number, password, u_type) values ('', '$name', '$uname', '$uemail', '$contact', '$pw', 'r')";
	
    
        if (mysqli_query($conn, $sql)) {
            echo "<script>
                    alert('Welcome to Tasty Heaven!!!');
                    window.location.href = 'signin.php';
                  </script>";
            exit();
        } else {
            echo "<script>
                    alert('Records not added, Try again!');
                    window.location.href = 'signup.php';
                  </script>";
            exit();
        }
        mysqli_close ($conn);
    }
}
	

?>