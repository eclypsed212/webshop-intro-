<?php

session_start();
require_once __DIR__ . "/database.php";

if($_SERVER["REQUEST_METHOD"] === "POST"){

     // Get login information
     $email = trim($_POST["email"] ?? "");
     $password = $_POST["password"] ?? "";
     // Check if the fields are empty
     if(empty($email) || empty($password)){
        exit("Please fill all fields!");
        
     }


  $sql = "SELECT id, username, email, password
      FROM users WHERE email = :email";
  $stmt = $pdo -> prepare($sql);
  $stmt -> execute([
    ":email" => $email
    
  ]);
  $user = $stmt->fetch(PDO::FETCH_ASSOC);

  if(!$user){
    exit("Ivalid email or password!");
}

if (!password_verify($password, $user["password"])){
    exit("Password is not correct!");
    
}

//regenerate the session ID for security

session_regenerate_id(true);

//Save user information in the session 

$_SESSION["user_id"] = $user["id"];
$_SESSION["username"] = $user["username"];
$_SESSION["email"] = $user["email"];

header("Location: ./user.php", true, 303);
exit;


}


