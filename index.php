<?php
    session_start();
?>

<!DOCTYPE html>

<html>

	<head>
		
		<link rel = "stylesheet" href = "./styles/index.css">
		<title>Tasty Heaven</title>
		<link rel="icon" type="image/png" href="images/head logo.png">
		
	</head>
	
	<body>
	
    <?php include 'header.php'; ?>


<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->

<section class="about2">
    <section class="about21">
        
        <div>
        <h1>Delicious Recipes for Every Palate</h1>
        <p>
                Welcome to our culinary haven! Here, you'll discover a world of flavors, 
                perfect for every occasion. Whether you need quick weeknight dinners or 
                gourmet weekend feasts, our easy-to-follow recipes will make cooking a joy. 
                From healthy meals packed with nutrients to indulgent desserts that satisfy 
                your sweet tooth, we have something for everyone. Join us as we explore the 
                art of cooking and make every meal a memorable experience.
        </p>
        <button onclick = "window.location.href = 'category.php';">View Recipe</button>
        </div>
        <div id="imgzoom">
        <img src="images/cook.png" id="about-image">
        </div>
    </section>
</section>

    <!-- Packages Section -->
    <section class="packages">
        <h2>Our Packages</h2>
        <p>Explore our carefully crafted packages designed to enhance your cooking 
            experience! Whether you’re a beginner eager to learn or an experienced 
            chef looking to refine your skills, we have something for everyone. 
            Our packages include a variety of curated recipes, meal plans, and exclusive 
            cooking tips tailored to suit your needs. Each package is crafted with love and
             attention to detail, ensuring you have the right tools and inspiration to create 
             delicious meals at home. Join us on this culinary journey and unlock your full 
             cooking potential!</p>
        <a href="packages.php" class="btn">View Packages</a>
    </section>

    <!-- Paragraph Section -->
    <section id="about3" class="about">
        <h1>Gallery of Culinary Creations</h1>
        <p>
        Dive into our vibrant gallery showcasing mouthwatering dishes 
        from our community! Here, you’ll find a delightful collection of 
        recipes brought to life by home cooks just like you. From colorful salads to 
        decadent desserts, each photo captures the passion and creativity that goes into cooking. 
        Get inspired by these delicious creations and discover new ideas for your next meal. Whether 
        you’re looking for plating inspiration or simply want to appreciate the art of food, our gallery 
        is a celebration of culinary joy and community spirit!
        </p>
    </section>


	<!-- Image Slider Section -->
    <div class="slider">
        <button class="prev"><</button>
        <img src="images/image1.jpg" alt="Slider Image" id="slider-image">
        <button class="next">></button>
    </div>

    <hr id = "imgHr">

    <!-- Paragraph Section -->
    <section id="about4" class="about">
        <h1>Access Your Recipe Hub</h1>
        <p>
        Ready to elevate your cooking skills? Sign up now to gain access to exclusive content, 
        personalized recipe suggestions, and the ability to connect with other home chefs. 
        If you’re already a member, log in to continue your culinary journey!
        </p>
        <button id='btn1'  type = 'button' onclick = "window.location.href = 'signin.php';">Sign in</button>
		<button id='btn2'  type = 'button' onclick = "window.location.href = 'signup.php';">Sign up</button>
    </section>


    <!-- Link to JavaScript file -->
    <script src="./js/index.js"></script>
	
				
<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
				
<?php include 'footer.php'; ?>
	
	</body>

</html>