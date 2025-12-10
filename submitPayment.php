<?php
    session_start();
?>

<?php

	include_once 'config.php';

?>

<?php

$uid = $_SESSION['user_id'];
$crd = trim($_POST['card_number']);

$query = "SELECT * FROM payment WHERE card_no = '{$crd}' AND user_id = '{$uid}' LIMIT 1";

$showResult = mysqli_query($conn, $query);

if ($showResult)
{
   if (mysqli_num_rows($showResult) == 1)
   {
      echo "<script>
       alert('You Already paid!!!');
       window.location.href = 'index.php';
       </script>";
   }
   else
   {
     
    $u_id = $_SESSION['user_id'];
   	$name = $_POST ["full_name"];
	$mail = $_POST ["email"];
    $card = $_POST ["card_number"];
	$exdate = $_POST ["expiry_date"];
    $cvv = $_POST ["cvv"];
	
	//insert query execution
	
	$sql = "insert into payment (payment_id, user_id, fullname, email, card_no, ex_date, cvv) values ('', '$u_id', '$name', '$mail', '$card', '$exdate', '$cvv')";
	
    $sql2 = "UPDATE `sign_up` SET `u_type` = 'p' WHERE `user_id` = $u_id";
    
        if (mysqli_query($conn, $sql)) {

            mysqli_query($conn, $sql2);

            echo "<script>
                    alert('Payment successful!!! Please sign in again');
                    window.location.href = 'signout.php';
                  </script>";
            exit();
        } else {
            echo "<script>
                    alert('Payment unsuccesful, Try again!');
                    window.location.href = 'payment.php';
                  </script>";
            exit();
        }
        mysqli_close ($conn);
    }
}


?>