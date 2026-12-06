<?php
session_start();
require_once "db.php";

// remember that the $_SESSION allow the php to remember the logged in user e.g
// $_SESSION["user_id"] = 5;
// $_SESSION["user_name"] = "John Doe";
 
 


if(empty($_SESSION["csrf_token"])){ 
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
    // now the php application has the CSRF token saved in the user's session 


}



$errors = []; 
$name = "";
$email = "";

if($_SERVER["REQUEST_METHOD"] == "POST" ){
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm = $_POST["confirm_password"] ?? "";
    $submitted_token = $_POST["csrf_token"] ?? ""; //is the token submited by the form


    if(!hash_equals($_SESSION["csrf_token"], $submitted_token)){
        http_response_code(403);
        die("Invalid CSRF token. Request rejected.");
    }

    // hash_equals() it checks the stored token in the session with the token submitted by the form

    if(!is_string($submitted_token) || !hash_equals($_SESSION["csrf_token"], $submitted_token)){
        $errors[] = "Invalid CSRF token. Request rejected.";
    }

    if($name === ""){
        $errors[] = "Name is required";
    }
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $errors[] = "Enter valid email address";
    }
    if(strlen($password) < 8){
        $errors[] = "Password must be atlease 8 characters";
    }
    if($password !== $confirm){
        $errors[] = "Password do not match.";
    }

    // checks if the email exits and return the user if it get
    if(empty($errors)){
        $sql = "SELECT id FROM users WHERE email = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if($user){
            $errors[] = "That email is already registered";
        }else{  
            $hash_password = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO users (name, email, password) VALUES(?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $name,
                $email,
                $hash_password,
            ]);

            header("Location: login.php?registered=1");
            exit;
            $errors[] = "Account created successfully. You can now <a href='login.php'>login</a>";
        }
        
    }

}

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <title>Register</title>
</head>
<body>
    <h2>Create Account</h2>
    <?php foreach($errors as $error): ?>
        <p style="color:red;"><?php echo htmlspecialchars($error); ?></p>

    <?php endforeach; ?>

    <form action="register.php" method="POST">
         <input 
            type="hidden" 
            name="csrf_token" 
            value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>"
                 
        >


        <label>Name:</label>
        <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>" required>
        <br><br>

        <label>Email:</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
        <br><br>

        <label>Password:</label>
        <input type="password" name="password" required>
        <br><br>

        <label>Confirm Password:</label>
        <input type="password" name="confirm_password" required>
        <br><br>

        <button type="submit">Register</button> 
        <a href="forgot_password.php">Forgot Password</a>
    </form>
    <p>Already have an account? <a href="login.php">Login here</a></p>
    
</body>
</html>
<!-- hellbbbbbbbbbbbbo -->