<?php

	include_once 'config.php';

?>

<?php

$title = trim($_POST['title']);

$query = "SELECT * FROM chef_recipe WHERE title = '{$title}' LIMIT 1";

$showResult = mysqli_query($conn, $query);

if ($showResult)
{
   if (mysqli_num_rows($showResult) == 1)
   {
      echo "<script>
       alert('Title has already been used!!!');
       window.location.href = 'addNewChefRecipe.php';
       </script>";
   }
   else
   {
       
    $imageName = $_FILES['recipeImage']['name'];
    $imageTmpName = $_FILES['recipeImage']['tmp_name'];
    $imageSize = $_FILES['recipeImage']['size'];
    $imageError = $_FILES['recipeImage']['error'];
    $imageType = $_FILES['recipeImage']['type'];

    $imageExt = explode('.', $imageName);
    $imageActualExt = strtolower(end($imageExt));
    $allowed = array('jpg', 'jpeg', 'png');

    if (in_array($imageActualExt, $allowed)) {
        if ($imageError === 0) {
            if ($imageSize < 5000000) { // Limit file size to 5MB
                $imageNewName = uniqid('', true) . "." . $imageActualExt;
                $imageDestination = __DIR__ . '/uploads/' . $imageNewName;
                move_uploaded_file($imageTmpName, $imageDestination);

                // Insert into database
                $ti = $_POST['title'];
                $cat = $_POST['category'];
                $des = $_POST['description'];
                $date = date('Y-m-d');

                $stmt = $conn->prepare("INSERT INTO chef_recipe (title, category, description, date, image) VALUES (?, ?, ?, ?, ?)");
                $stmt->bind_param("sssss", $ti, $cat, $des, $date, $imageNewName);

                

                if ($stmt->execute()) {
                    echo "<script>
                            alert('Recipe added successfully!');
                            window.location.href = 'CHDash.php';
                          </script>";
                    exit();
                } else {
                    echo "<script>
                            alert('Failed to add recipe, try again!');
                            window.location.href = 'addNewChefRecipe.php';
                          </script>";
                    exit();
                }
            } else {
                echo "<script>
                            alert('Your file is too large!');
                            window.location.href = 'addNewChefRecipe.php';
                      </script>";
            }
        } else {
            echo "<script>
                        alert('Error uploading the file!');
                        window.location.href = 'addNewChefRecipe.php';
                  </script>";
        }
    } else {
        echo "<script>
                    alert('You cannot upload files of this type!');
                    window.location.href = 'addNewChefRecipeS.php';
              </script>";
    }
}
}
mysqli_close ($conn);
	

?>