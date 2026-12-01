<?php

session_start();
if(!isset($_SESSION["user_id"])){
    header("Location: login.php");
    
    exit;
}

?>


<!DOCTYPE html>
<html lang="en">
<head>

    <link rel="stylesheet" href="style.css">

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
</head>
<body>
    <h1>Welcom to your Dashboard</h1>
    <p>Hello,
        <?php echo 
        htmlspecialchars($_SESSION["user_name"]); ?>
        </p>

    <a href="profile.php">My Profile</a>
    <br><br>
    <p>You are successfully logged in</p>
    <a href="logout.php">Logout</a>
</body>
</html>