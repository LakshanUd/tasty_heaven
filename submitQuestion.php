<?php
    session_start();
?>

<?php

	include_once 'config.php';

?>

<?php

      
   	$name = $_POST ["name"];
	$no = $_POST ["number"];
	$email = $_POST ["email"];
    $ques = $_POST ["question"];
    $date = date('Y-m-d');
	
	//insert query execution 
	
	$sql = "insert into question (q_id, name, number, email, question, date) values ('', '$name', '$no', '$email', '$quesS', '$date')";
	
    
        if (mysqli_query($conn, $sql)) {
            echo "<script>
                    alert('Subitted Successfully. Our staff will contact u soon!!!');
                    window.location.href = 'contactus.php';
                  </script>";
            exit();
        } else {
            echo "<script>
                    alert('Submittion failed, Please try again!');
                    window.location.href = 'contactus.php';
                  </script>";
            exit();
        }
        mysqli_close ($conn);	

?>