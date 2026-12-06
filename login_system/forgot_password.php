<?php

require_once "db.php";
if(empty($_SESSION["csrf_token"])){  
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$errors[] = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){  
    $email = trim($_POST["email"] ?? "");
    $submitted_token = $_POST["csrf_token"] ?? ""; 
    if(!is_string($submitted_token) || !hash_equals($_SESSION["csrf_token"],
    $submitted_token)){
        $errors[] = "Invalid request. Please refresh the page and try again.";

    }
    else{  
        $email = filter_var($email, FILTER_VALIDATE_EMAIL);
        if(!$email){
            $errors[] = "Please enter a valid email address";
        }
        else{    
            $sql = "SELECT id FROM users WHERE email = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            if($user){ 
                $token = bin2hex(random_bytes(32));
                $expires_at = date("Y-m-d H:i:s", time()+(30*60));

                $sql = "UPDATE users 
                                SET reset_token = ?,
                                    reset_token_expires_at = ? 
                                WHERE id = ?";

                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    $token, 
                    $expires_at, 
                    $user["id"]
                ]);
                
            }

            $errors[] = "If an account exists with that email,you will
                    receive password reset instructions";

        }
    }

}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Forgot Password</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Forgot Your Password?</h2>

        <p>Enter your regestered email address</p>
        
        <?php if(!empty($errors)): ?>
            <p class="message">
                <?php echo
                        htmlspecialchars((string) $errors)
                ?>
            </p>

        <?php endif; ?>

        <form method="POST" action="">
            <input
                type="hidden"
                name="csrf_token"
                value="<?php
                    htmlspecialchars($_SESSION["csrf_token"])
                    ?>
            >

            <label>Email Address</label>
            <input 
                type="email"
                name="email"
                placeholder="Enter your email"
                required
            >

            <button type="submit">
                Request Password Reset
            </button>

        </form>
        <p>
            <a href="login.php">Back to Login</a>
        </p>

    </div>
    
</body>
</html>