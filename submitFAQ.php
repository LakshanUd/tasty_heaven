<?php

	include_once 'config.php';

?>

<?php

$que = trim($_POST['question']);

$query = "SELECT * FROM faq WHERE question = '{$que}' LIMIT 1";

$showResult = mysqli_query($conn, $query);

if ($showResult)
{
   if (mysqli_num_rows($showResult) == 1)
   {
      echo "<script>
       alert('Question is Already in FAQ!!!');
       window.location.href = 'addNewFAQ.php';
       </script>";
   }
   else
   {
       
   	$qu = $_POST ["question"];
	$ans = $_POST ["answer"];
	
	//insert query execution
	
	$sql = "insert into faq (faq_id, question, answer) values ('', '$qu', '$ans')";
	
    
        if (mysqli_query($conn, $sql)) {
            echo "<script>
                    alert('FAQ added!!!');
                    window.location.href = 'CMDash.php';
                  </script>";
            exit();
        } else {
            echo "<script>
                    alert('FAQ not added, Try again!');
                    window.location.href = 'addNewFAQ.php';
                  </script>";
            exit();
        }
        mysqli_close ($conn);
    }
}
	

?>