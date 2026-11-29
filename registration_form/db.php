<?php

$host = "localhost";
$dbname = "school_db";
$username = "root";
$password = "";

try{
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );


    $pdo = setAttribute(
        PDO::ATTP_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );
    echo "Database connection successfully";

} catch(PDOException $e){
    die("Database connection failed");
}


?>