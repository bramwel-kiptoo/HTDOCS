<?php
session_start();
require_once "db.php";


if(empty($_SESSION['csrf_token'])){
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}





if(!isset($_SESSION["user_id"])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION["user_id"];
$errors = [];

if($_SERVER["REQUEST_METHOD"] == "POST"){ 
    $current_password = $_POST["current_password"] ?? "";
    $new_password = $_POST["new_password"] ?? "";   
    $confirm_password = $_POST["confirm_password"] ?? "";

    $submitted_token = $_POST['csrf_token'] ?? ""; //is the token submited by the form
    if(!hash_equals($_SESSION['csrf_token'], $submitted_token)){
        http_response_code(403);
        die("Invalid CSRF token. Request rejected.");
    }


    $sql = "SELECT password FROM users WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$user_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if(!$user){
        $errors[] = "User account not found";
    }
     elseif(!password_verify($current_password, $user["password"])){
        $errors[] = "Current password is incorrect";
    } elseif(strlen($new_password) < 8){
        $errors[] = "New password must be at least 8 characters long";

    }elseif($new_password !== $confirm_password){
        $errors[] = "The new password does not match";
    } else{
        $hashedPassword = password_hash($new_password, PASSWORD_DEFAULT);
        $sql = "UPDATE users SET password = ? WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$hashedPassword, $user_id]);
        $errors[] = "Password changed successfully";
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Change Password</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- <div class="container"> -->
        <h1>Change Password</h1> 
        <?php if(!empty($errors)): ?> 
            <p class="message">
                <?php echo htmlspecialchars(implode(", ", $errors)); ?>
            </p>
        <?php endif; ?>

        <form action="change_password.php" method="POST">
            <label>Current Password:</label>
            <input 
                type="hidden" 
                name="csrf_token" 
                value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>"
            >
            <input type="password" name="current_password" required>
            <br><br>
            <label>New Password:</label>
            <input type="password" name="new_password" required>
            <br><br>
            <label>Confirm New Password:</label>
            <input type="password" name="confirm_password" required>
            <br><br>
            <button type="submit">Change Password</button>
        </form>
        <br>
        <a href="profile.php">Back to Profile</a>
    <!-- </div> -->
    
</body>
</html>