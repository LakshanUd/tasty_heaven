<?php
    session_start();
?>


<?php
    
    if(!isset($_SESSION['user_name']))
    {
        echo "<script>
                    alert('You have to sign in as an Admin first!!!');
                    window.location.href = 'ADsignin.php';
                  </script>";
            exit();
    }
    if ($_SESSION['user_name'] == 'r')
    {
        echo "<script>
                    window.location.href = 'rUserDash.php';
                </script>";
            exit();
    }
    if ($_SESSION['user_name'] == 'p')
    {
        echo "<script>
                    window.location.href = 'pUserDash.php';
                </script>";
            exit();
    }
    if ($_SESSION['user_name'] == 'm')
    {
        echo "<script>
                    window.location.href = 'CMDash.php';
                </script>";
            exit();
    }
    if ($_SESSION['user_name'] == 'c')
    {
        echo "<script>
                    window.location.href = 'CHDash.php';
                </script>";
            exit();
    }
?>

<?php

	include_once 'config.php';

?>

<!DOCTYPE html>

<html>

	<head>
		
		<link rel = "stylesheet" href = "styles/Dash.css"> 
		<title>Tasty Heaven</title>
		<link rel="icon" type="image/png" href="images/head logo.png">
		
	</head>
	
	<body>
	
    <?php include 'header.php'; ?>


<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
	
		<div class="banner">
        <p>Update: Tasty's special! How to make French Fries</p>
    </div>

    <section class="user-dashboard">
            <div class="sidebar">
                <button class="dashNav" id="button1">Dashboard</button><br><br>
                <button class="dashNav" id="button2">Staff Manage</button><br><br>
                <button class="dashNav" id="button3">Log Out</button><br><br>
            </div>

            <div class="content-div" id="div1">
                <div class="user-info">
                    <?php
                        $u_name = $_SESSION['name'];
                        echo"<h2>Hello $u_name</h2>"
                    ?>
                    <p>Welcome to the Admin Dashboard</p>
                </div>
                <div class="controls">
                    <h3>Regular User Details</h3>
                    <button id="addNewbtn" onclick="window.location.href = 'addNewUser.php'">Add new User</button>

                    <?php                    
                        $u_id = $_SESSION['user_id'];
                        $sql = "SELECT * FROM sign_up WHERE u_type = 'r';";
                        $result = mysqli_query($conn, $sql);
                        $resultCheck = mysqli_num_rows($result);

                        if ($resultCheck <= 0)
                        {
                            echo "<h4 style='color:red;'>No any Users</h4>";
                        }
                    ?>

                    <table>
                        <thead>
                            <tr>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Contact Number</th>
                            <th>Manage</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                            while ($row = mysqli_fetch_assoc($result)) {
                            echo "<tr><td>" .
                                    $row['username'] . "</td><td>" .
                                    $row['email'] . "</td><td>" . 
                                    $row['contact_number'] . "</td><td style='text-align:center;'>
                                    <button class='viewbtn' onclick=\"window.location.href ='viewUser.php?user_id=" . urlencode($row['user_id']) . "'\">View</button>
                                    <button class='editbtn' onclick=\"window.location.href ='updateUser.php?user_id=" . urlencode($row['user_id']) . "'\">Edit</button>
                                    <button class='dltbtn' data-recipe-id='" . $row['user_id'] . "'>Delete</button>
                                    </td>
                                </tr>";
}
?>

                        </tbody>
                    </table>
                </div>

                <div class="controls" id="controls2">
                    <h3>Premium User Details</h3>
                    <button id="addNewbtn" onclick="window.location.href = 'addNewUser.php'">Add new User</button>

                    <?php                    
                        $u_id = $_SESSION['user_id'];
                        $sql = "SELECT * FROM sign_up WHERE u_type = 'p';";
                        $result = mysqli_query($conn, $sql);
                        $resultCheck = mysqli_num_rows($result);

                        if ($resultCheck <= 0)
                        {
                            echo "<h4 style='color:red;'>No any Users</h4>";
                        }
                    ?>

                    <table>
                        <thead>
                            <tr>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Contact Number</th>
                            <th>Manage</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                            while ($row = mysqli_fetch_assoc($result)) {
                            echo "<tr><td>" .
                                    $row['username'] . "</td><td>" .
                                    $row['email'] . "</td><td>" . 
                                    $row['contact_number'] . "</td><td style='text-align:center;'>
                                    <button class='viewbtn' onclick=\"window.location.href ='viewUser.php?user_id=" . urlencode($row['user_id']) . "'\">View</button>
                                    <button class='editbtn' onclick=\"window.location.href ='updateUser.php?user_id=" . urlencode($row['user_id']) . "'\">Edit</button>
                                    <button class='dltbtn' data-recipe-id='" . $row['user_id'] . "'>Delete</button>
                                    </td>
                                </tr>";
}
?>

                        </tbody>
                    </table>
                </div>

            </div>

            <div id="div2" class="content-div">
                
            <div class="user-info">
                    <?php
                        $u_name = $_SESSION['name'];
                        echo"<h2>Hello $u_name</h2>"
                    ?>
                    <p>Welcome to the Admin Dashboard</p>
                </div>
                <div class="controls">
                    <h3>Chefs Details</h3>
                    <button id="addNewbtn" onclick="window.location.href = 'addNewCH.php'">Add new Chef</button>

                    <?php                    
                        $u_id = $_SESSION['user_id'];
                        $sql = "SELECT * FROM chef;";
                        $result = mysqli_query($conn, $sql);
                        $resultCheck = mysqli_num_rows($result);

                        if ($resultCheck <= 0)
                        {
                            echo "<h4 style='color:red;'>No any Chefs</h4>";
                        }
                    ?>

                    <table>
                        <thead>
                            <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Contact Number</th>
                            <th>Manage</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                            while ($row = mysqli_fetch_assoc($result)) {
                            echo "<tr><td>" .
                                    $row['name'] . "</td><td>" .
                                    $row['email'] . "</td><td>" . 
                                    $row['contact'] . "</td><td style='text-align:center;'>        
                                    <button class='editbtn' onclick=\"window.location.href ='updateCH.php?chef_id=" . urlencode($row['chef_id']) . "'\">Edit</button>
                                    <button class='deletebtn' onclick=\"confirmDeleteChef('" . urlencode($row['chef_id']) . "')\">Delete</button>
                                    </td>
                                </tr>";
}
?>

                        </tbody>
                    </table>
                </div>

                <div class="controls" id="controls2">
                    <h3>Content Manager Details</h3>
                    <button id="addNewbtn" onclick="window.location.href = 'addNewCM.php'">Add new Content Manager</button>

                    <?php                    
                        $u_id = $_SESSION['user_id'];
                        $sql = "SELECT * FROM cmanager;";
                        $result = mysqli_query($conn, $sql);
                        $resultCheck = mysqli_num_rows($result);

                        if ($resultCheck <= 0)
                        {
                            echo "<h4 style='color:red;'>No any Content Managers</h4>";
                        }
                    ?>

                    <table>
                        <thead>
                            <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Contact Number</th>
                            <th>Manage</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                            while ($row = mysqli_fetch_assoc($result)) {
                            echo "<tr><td>" .
                                    $row['name'] . "</td><td>" .
                                    $row['email'] . "</td><td>" . 
                                    $row['contact'] . "</td><td style='text-align:center;'>        
                                    <button class='editbtn' onclick=\"window.location.href ='updateCM.php?cm_id=" . urlencode($row['cm_id']) . "'\">Edit</button>
                                    <button class='deletebtn' onclick=\"confirmDeleteCM('" . urlencode($row['cm_id']) . "')\">Delete</button>
                                    </td>
                                </tr>";
}
?>

                        </tbody>
                    </table>
                </div>
            
            </div>

            <div id="div3" class="content-div">
                <h2>Confirm Sign Out?</h2>
                <p>Please verify your sign out by click confirm</p>
                <button id="confirmbtn" onclick="window.location.href = 'signout.php'">Confirm</button>
                <button id="cancelbtn" onclick="window.location.href = 'ADDash.php'">Cancel</button>
            </div>

    <div id="popupOverlay" class="overlay">
        <div class="popup">
            <h2>Are you sure you want to delete this item?</h2>
            <div class="popup-buttons">
                <button id="confirmDelete">Yes, Delete</button>
                <button id="cancelDelete">Cancel</button>
            </div>
        </div>
    </div>
            <script>
              const userName = <?php echo json_encode($_SESSION['user_name']); ?>;
            </script>            
            <script src="./js/userDash.js"></script>
            <script src="./js/confirmDelete.js"></script>
        </section>
	
				
<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
<!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE--> <!--DO NOT EDIT ANYTHING IN ABOVE-->
				
<?php include 'footer.php'; ?>
	
	</body>

</html>