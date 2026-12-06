<?php

require_once "db.php";

if(empty($_SESSION["csrf_token"])){     
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

if(!isset($_SESSION["user_id"])){ 
    header("Location: login.php");
    exit;
}

if($_SESSION['user_role'] !== 'admin'){
    http_response_code(403);
    die("Access denied. You do not have permission to delete users.");
}

// deleting an account is an action that should only be performed via a POST request to prevent accidental deletions through GET requests or URL manipulation.
// deleting an account is an action that changes the database state
if ($_SERVER["REQUEST_METHOD"] !== "POST"){ 
    http_response_code(405);
    die("Method Not Allowed. Only POST requests are allowed.");
}

$submitted_token = $_POST["csrf_token"] ?? ""; //is the token submited by the form
if(!hash_equals($_SESSION["csrf_token"], $submitted_token)){ 
    http_response_code(403);
    die("Invalid CSRF token. Request rejected.");
}

// Get user ID from POST data and validate it as an integer to prevent SQL injection and ensure that the user ID is a valid integer.
// it retrieve the ID of the account being deleted from the POST data and validates it as an integer. This is important to prevent SQL injection and ensure that the user ID is a valid integer.

$target_user_id = filter_input(INPUT_POST, "user_id", FILTER_VALIDATE_INT); 

if(!$target_user_id){
    die("Invalid user ID. Please provide a valid user ID.");
}


// prevent deleting your own account here
if($target_user_id == $_SESSION["user_id"]){
    die("You cannot delete your own account here.");
}

$sql = "DELETE FROM users WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$target_user_id]);

header("Location: admin.php");
exit;


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="style.css">


    <title>Delete User</title>
</head>
<body>
    <h1>Delete User</h1>

    <td>
        <?php if($user["id"] != $_SESSION["user_id"]): ?>//the id of the user being deleted is not the same as the id of the logged in user
            <form method="POST" action="delete_user.php">
                <input 
                    type="hidden" 
                    name="user_id" 
                    value="<?php echo htmlspecialchars((string) $user["id"]); ?>"
                >
                <input
                    type="hidden" 
                    name="csrf_token" 
                    value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>"
                >
                <button type="submit">Delete</button>
            </form>
            
            <?php else: ?>
                <p>You cannot delete your own account here.</p>
        <?php endif ?>

    </td>
    
</body>
</html>




