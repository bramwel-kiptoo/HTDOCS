<?php
require "db.php";

$message = "";

if($_SERVER["REQUEST_METHOD"] === "POST"){
    $email = trim($_POST["email"] ?? "");
    $password = $_POST[password] ?? "";

    $stmt = $pdo->prepare(
        "SELECT * FROM users WHERE email = :email"
    );
    $stmt->execute(["email" => $email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if($user && password_verify($password, $user["password"])){
        session_regenerate_id(true);

        $_SESSION["user_id"] = $user["id"];
        $_SESSION["username"] = $user["username"];

        header("Location: dashboard.php");
        exit;
    } else{
        $message = "Incorrect email or password";
    }
}

?>


<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Login</h1>
    <p>
        <?= htmlspecialchars($message) ?>
    </p>
    <form method="POST"> 
        <input type="email"
                name="email"
                placeholder="Email"
                required>
        <br>
        <input type="password"
                name="password"
                placeholder="Password"
                required>
        <br>

        <button type="submit">Login</button>
    </form>
    <a href="register.php">Create Account</a>
</body>
</html>
