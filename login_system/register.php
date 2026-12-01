<?php
require_once "db.php";
$message ="";


if($_SERVER["REQUEST_METHOD"] == "POST"){
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if(empty($name) || empty($email) || empty($password)){
        $message = "All fields are required";
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $message = "Please enter a valid email address";
    } elseif(strlen($password) < 8){
        $message = "Password must be attlease 8 characters";
    } else{
        $hashedPassword = password_hash(
            $password, PASSWORD_DEFAULT
        );

        try{
            $sql = "INSERT INTO users(name, email, password)
                    VALUES(?, ?, ?)";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $name,
                $email,
                $hashedPassword
            ]);
            $message = "Registration successful! You can now login";
        } catch(PDOException $e){
            if($e->getCode() ==23000){
                $message = "This email is already registered";
            } else{
                $message = "Something went wrong. please try again";
            }
        }

    }
}    

?>


<!DOCTYPE html>
<html lang="en">
<head>

    <link rel="stylesheet" href="style.css">

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
</head>
<body>
    <h1>Create Account</h1>

    <?php if (!empty($message)): ?>

        <p><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <form action="register.php" method="POST">
        <label>Full Name</label>
        <input type="text" name="name" required>
        <br><br>

        <label>Email</label>
        <input type="email" name="email" required>
        <br><br>

        <label>Password</label>
        <input type="Password" name="password" required>
        <br><br>

        <button type="submit">Register</button>

    </form>
    <p>
        Already have an account?
        <a href="login.php">Login here</a>
    </p>
</body>
</html>