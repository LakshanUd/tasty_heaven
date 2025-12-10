<?php
    session_start();
?>

<?php
    include_once 'config.php';
    
    $query = "SELECT * FROM faq";
    $result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>

<html>

	<head>
		
		<link rel = "stylesheet" href = "./styles/faq.css">
		<title>Tasty Heaven</title>
		<link rel="icon" type="image/png" href="images/head logo.png">
		
	</head>
	
	<body>
	
    <?php include 'header.php'; ?>


<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
	
<!-- Banner -->
<div id ="conDiv1">
	<h1 id="contactH1">Frequently Asked Questions</h1>
	<h2 id="contactSlogan">Explore answers to your cooking questions</h2>
</div>

    <!-- FAQ Section -->
    <section class="faq-section">
        <div class="faq-container">
            <?php
            if ($result && mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo '
                    <div class="faq-item">
                        <div class="question">
                            <h2>' . htmlspecialchars($row['question']) . '</h2>
                            <span class="toggle-btn">+</span>
                        </div>
                        <div class="answer">
                            <p>' . nl2br(htmlspecialchars($row['answer'])) . '</p>
                        </div>
                    </div>
                    ';
                }
            } else {
                echo '<p>No FAQs available at the moment.</p>';
            }
            ?>
        </div>
    </section>

    <!-- Include JavaScript -->
    <script src="js/faq.js"></script>		
	
				
<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
				
<?php include 'footer.php'; ?>
	
	</body>

</html>