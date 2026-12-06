<?php
session_start();
require_once "db.php";

if(empty($_SESSION["csrf_token"])){ 
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));

}



if(isset($_SESSION["user_id"])){
    header("Location: dashboard.php");
    exit;
}

$message = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
$submitted_token = $_POST["csrf_token"] ?? ""; //is the token submited by the form

if(!hash_equals($_SESSION["csrf_token"], $submitted_token)){
    http_response_code(403);
    die("Invalid CSRF token. Request rejected.");
}

    if(empty($email) || empty($password)){
        $message = "Please enter your email and password";
    } else{
        $sql = "SELECT id, name, email, password, role FROM users WHERE email = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);



// if($user && password_verify($password, $user["password"]))
// the user here means that the database found a user with that email
// password_verify($password, $user["password"]) means it checks whether the password entered by the user matches
// the password hash stored in the database

        
if($user && password_verify($password, $user["password"])){
             session_regenerate_id(true);

            $_SESSION["user_id"] = $user["id"];
            $_SESSION["user_name"] = $user["name"];
            $_SESSION["user_email"] = $user["email"];
            $_SESSION["user_role"] = $user["role"];

            header("Location: dashboard.php");//it tells the browser to go to dashboard.php...this file is alwys at top
                 //of a file so that output is sent to the browser
            exit;//this stops php from executing the rest of the page
        } else{
            $message = "invalid email or password";
        }
    }
}

?>


<!DOCTYPE html>
<html lang="en">
<head>

    <link rel="stylesheet" href="style.css">
 
    <title>Login</title>
</head>
<body>
    <h1>Login</h1>
    <?php if(isset($_GET["registered"])): ?>
        <p style="color:red;"> Registration successful. Please log in </p>
    <?php endif; ?>
    <?php if($message): ?>
        <p style="color:red;"><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>


    <form action="login.php" method="POST">
        <label>Email:</label>
        <input
            type="hidden"
            name="csrf_token"
            value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>"
        >
        <input
            type="email"
            name="email"
            required
        > 
        <br><br>

        <label>Password:</label>
        <input
            type="password"
            name="password"
            required
        >
        <br><br>

        <button type="submit">Login</button>

    </form>
        <p>
            Don't have an account? 
            <a href="register.php">Register here</a>
        </p>

</body>
</html>