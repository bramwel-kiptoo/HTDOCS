<?php
session_start();
require_once "db.php";


if(!isset($_SESSION["user_id"])){
    header("Location: login.php");
    exit;
}
 
?>



<!DOCTYPE html>
<html lang="en">
<head>

    <link rel="stylesheet" href="style.css">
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

    <?php endif ?>

</body>
</html>