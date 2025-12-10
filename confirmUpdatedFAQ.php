<?php
    session_start();
?>

<?php

	include_once 'config.php';

?>



<?php

$id = $_GET['faq_id'];

$query = "SELECT * FROM faq WHERE faq_id = '{$id}' LIMIT 1";

$showResult = mysqli_query($conn, $query);

if ($showResult)
{
          
   	$que = $_POST ["question"];
	$ans = $_POST ["answer"];
	
	//insert query execution
	
	$update = mysqli_query($conn, "UPDATE `faq` SET  `question` = '$que', `answer` = '$ans' WHERE `faq`.`faq_id` = '$id';");
	
    
        
            echo "<script>
                    alert('Updated Successful!!!');
                    window.location.href = 'CMDash.php';
                  </script>";
            exit();
       
        mysqli_close ($conn);
}

	

?>