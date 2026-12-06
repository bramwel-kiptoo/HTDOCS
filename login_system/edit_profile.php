<?php
session_start();
require_once "db.php";

if(!isset($_SESSION["user_id"])){
    header("Location: login.php");
    exit;
}
$user_id = $_SESSION["user_id"];
$message = "";

$sql = "SELECT 
id, name, email 
FROM users 
WHERE id = ?";


$stmt = $pdo->prepare($sql);
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$user){
    session_destroy();
    header("Location: login.php");
    exit;
}
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");

    

    if(empty($name) || empty($email)){
        $message = "Name and email are required";
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $message = "Please enter a valid email";
    } else{
        try{
            $sql = "UPDATE users
             SET name = ?, email = ? 
             WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $name,
                $email,
                $user_id,
            ]);

            $_SESSION["user_name"] = $name;
            $_SESSION["user_email"] = $email;

            $message = "Profile update successfully";

            $user["name"] = $name;
            $user["email"] = $email;
        

        } catch(PDOException $e){
            if($e->getCode() == 23000){
                $message = "This email is already used by another account";
            } else{
                $message = "Unable to update profile";
            }

        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head> 
    <title>Edit Profile</title>
    <link rel="stylesheet" href="style.css">
</head>
<body> 
    <h1>Edit Profile</h1>

    <!-- <div class="container"> -->
       
        <?php if(!empty($message)) ?>
            <p class="message">
                <?php
                    echo htmlspecialchars($message)
                ?>
            </p>

            <form action="edit_profile.php" method="POST">
                <label>Name:</label>
                <input
                    type="text"
                    name="name"
                    value="<?php echo htmlspecialchars($user["name"]) ?>"
                    required
                >

                <label>Email:</label>
                <input
                    type="email"
                    name="email"
                    value="<?php echo htmlspecialchars($user["email"]) ?>"
                    required
                >

                <button type="submit">Save Changes</button>

            </form>

            <br>
            <a href="profile.php">View Profile</a>
            <br><br>
            <a href="dashboard.php">Dashboard</a>
    <!-- </div> -->
    
</body>
</html>