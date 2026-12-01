<?php 
session_start();
require_once "db.php";

if(!isset($_SESSION["user_id"])){
    header("Location: login.php");
    exit;
}


$user_id = $_SESSION["user_id"];

$sql = "SELECT id, name, email, created_at FROM users WHERE id = ?";

$stmt = $pdo->prepare($sql);
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$user){
    session_destroy();
    header("Location: login.php");
    exit;
}

?>
<!DOCTYPE html>
<html lang="en">
<head> 
    <title>My Profile</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="countainer">
        <h1>My Profile</h1>

        <p>
            <strong>User ID:</strong>
            <?php echo htmlspecialchars((string)
                $user["id"]); ?>
        </p>  
        <p>
            <strong>Name</strong>
            <?php echo htmlspecialchars($user["name"]); ?>
        </p> 
        <p>
            <strong>Email</strong>
            <?php echo htmlspecialchars($user["email"]); ?>
        </p>  
        <p>
            <strong>Registered</strong>
            <?php echo htmlspecialchars($user["created_at"]); ?>
        </p> 

        <a href="dashboard.php">Back to Dashboard</a>
        <br><br>
        <a href="logout.php">Logout</a>

    </div>
    
</body>
</html>