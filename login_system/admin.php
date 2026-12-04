<?php
session_start();
require_once "db.php";

if(!isset($_SESSION["user_id"])){
    header("Location: login.php");
    exit;
}

if($_SESSION["user_role"] !== "admin"){
    http_response_code(403);
    die("Access denied. Administrators only.");
}

$sql = "SELECT id, name, email, role, created_at FROM users 
               ORDER BY id DESC";
$stmt = $pdo->query($sql);
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);//we use fetchAll to retrieve all rows returned by the query 


?>

<!DOCTYPE html>
<html lang="en">
<head> 
    <title>Admin Panel</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- <div class="container"> -->
        <h1>Admin Panel</h1>
        <p>Welcome, 
            <?php echo htmlspecialchars($_SESSION["user_name"]); ?>!
        </p>
        <h2>Registered Users</h2>

        <table border="1" cellpadding="10">
            <tr>
                <th>ID</th> 
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Registered</th>                
            </tr>
            <?php foreach($users as $user): ?> 
                <tr>
                    <td><?php echo htmlspecialchars($user["id"]); ?></td>
                    <td><?php echo htmlspecialchars($user["name"]); ?></td>
                    <td><?php echo htmlspecialchars($user["email"]); ?></td>
                    <td><?php echo htmlspecialchars($user["role"]); ?></td>
                    <td><?php echo htmlspecialchars($user["created_at"]); ?></td>
                 </tr>
            <?php endforeach; ?>
        </table>
        <br>
        <a href="dashboard.php">Back to Dashboard</a>
        <br><br>
        <a href="logout.php">Logout</a>

    <!-- </div> -->
    
</body>
</html>