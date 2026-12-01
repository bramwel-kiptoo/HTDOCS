<?php

session_start();
 
?>

<!DOCTYPE html>
<html lang="en">
<head>

    <link rel="stylesheet" href="style.css">

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Website</title>
</head>
<body>
    <h1>Welcom to my website</h>
    <?php if(isset($_SESSION["user_id"])): ?>
        <p>
            Hello,
            <?php echo
            htmlspecialchars($_SESSION["user_name"]); ?>
        </p>
        <a href="dashboard.php">Go to Dashboard</a>
        <br><br>
        
        <?php else: ?>

            <a href="logout.php">Logout</a>
            <br><br>
            <a href="register.php">Register</a>
            <br><br>
            <a href="login.php">Login</a>

    <?php endif ?>

</body>
</html>