<?php
    session_start();
?>

<?php

	include_once 'config.php';

?>

<?php

    
	 $email = trim($_POST['email']);
     $pw = $_POST['password'];

     $query = "SELECT * FROM admin WHERE email = '{$email}' AND password = '{$pw}' LIMIT 1";

     $showResult = mysqli_query($conn, $query);

     if ($showResult)
     {
        if (mysqli_num_rows($showResult) == 1)
        {
            $user = mysqli_fetch_assoc($showResult);

            $_SESSION['user_name'] = $user['u_type'];
            $_SESSION['user_id'] = $user['admin_id'];
            $_SESSION['name'] = $user['name'];
            
            header("Location: ADDash.php");
        }
        else
        {
            echo "<script>
                    alert('Invalid Username or Password!!!');
                    window.location.href = 'ADsignin.php';
                </script>";
        }
     }
     
	

?>