<?php
session_start();
if(!isset($_SESSION["user_id"])){
    header("Location: Login.php");
    exit;
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="syle.css">
</head>
<body> 
    <h1>Welcom,<?=htmlspecialchars($_SESSION["username"]) ?>!</h1>
     <p>You are logged in </p>
     <a href="index.php">Manage Students</a>
     <br><br>
 
    <a href="login.php">Logout</a>
</body>
</html>