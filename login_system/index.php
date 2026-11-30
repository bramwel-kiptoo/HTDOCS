<?php

session_start();

?>

<!DOCTYPE html>
<html lang="en">
<head>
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
</body>
</html>