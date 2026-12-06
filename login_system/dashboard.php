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
    <div class="contabbbbinerh">
    <h1>Welcom to your Dashboard</h1>
    <h2>
        Welcom, 
        <?php echo
            htmlspecialchars($_SESSION["user_name"])
        ?>
    </h2>

    <p>Your email is:,
        <?php echo
        htmlspecialchars($_SESSION["user_email"]); ?>
    </p>
    <p>
        Your user ID:
        <?php echo htmlspecialchars( $_SESSION["user_id"]) ?>
    </p>

    <a href="profile.php">My Profile</a>
    <br><br>
    <p>You are successfully logged in</p>
    <a href="logout.php">Logout</a>

    <br><br>
    <a href="index.php">Go to homepage</a>

    <br><br>

    </div>
    <a href="edit_profile.php">Go to Edit page</a>

    <br><br>
    <a href="change_password.php">Go to changePassword</a>

    <br><br>
    <a href="admin.php">Go to Admin Panel</a>

    <br><br>
    <a href="delete_user.php">Delete User</a>
    
</body>
</html>