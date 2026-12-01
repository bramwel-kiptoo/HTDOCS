<?php

require_once "db.php";
if(!isset($_SESSION["user_id"])){
    header("Location: login.php");
    exit;
}
$user_id = $_SESSION["user_id"];
$message = "";

$sql = "SELECT id, name, email FROM users where id = ?";
$stmt = $pdo->prepare($sql);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$user){
    session_destroy();
    header("Location: login.php");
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
            $sql = "UPDATE users SET name = ?, email = ? WHERE id = ?";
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