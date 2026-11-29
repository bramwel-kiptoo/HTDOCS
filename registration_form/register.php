<?php

require "db.php";
$message = "";

if($_SERVER["REQUEST_METHOD"] === "POST" ){
    $username = trim($_POST["username"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if($username === "" || $email === "" || $password === ""){
        $message = "Please fill in all filds";
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email";

    } elseif(strlen($password) < 8) {
        $message = "Password must be at least 8 characters";
    } else {
        $hashedPassword = password_hash(
            $password,
            PASSWORD_DEFAULT
        );
        try{
            $sql = "INSERT INTO users (username, email, password)
                    VALUES(:username, :email, :password)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                "username" => $username,
                "email" => $email,
                "password" => $hashedPassword
            ]);
            $message = "Account created You can log in";

        } catch(PDOException $e){
            &message = "Username or email may already exist";   
        }
        
    }
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Create Account</h1>
    <p>
        <?= htmlspecialchars($message) ?>
    </p>
    <form method="POST">
        <input name="username" 
                placeholder="username"
                required>
        <br>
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

        <button type="submit">Register</button>
    </form>
    <a href="login.php">Login</a>
</body>
</html>