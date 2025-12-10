<?php
    session_start();
?>

<?php

	include_once 'config.php';

?>

<?php

    
	 $email = trim($_POST['email']);
     $pw = $_POST['password'];

     $query = "SELECT * FROM sign_up WHERE email = '{$email}' AND password = '{$pw}' LIMIT 1";

     $showResult = mysqli_query($conn, $query);

     if ($showResult)
     {
        if (mysqli_num_rows($showResult) == 1)
        {
            $user = mysqli_fetch_assoc($showResult);

            $_SESSION['user_name'] = $user['u_type'];
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['name'] = $user['username'];
            
            header("Location: index.php");
        }
        else
        {
            echo "<script>
                    alert('Invalid Username or Password!!!');
                    window.location.href = 'signin.php';
                </script>";
        }
     }
     
	

?>