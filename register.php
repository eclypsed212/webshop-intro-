
<?php
require_once __DIR__ . "/database.php";
# get information from  user (email and password) || also we add filter for email/username without space 
if ($_SERVER["REQUEST_METHOD"] === "POST"){
    $username = trim($_POST["username"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirmPassword = $_POST["confirm_password"] ?? "";
    
  
   
    
# check if fields is empty 
    if(empty($username) || empty($email) || empty($password) || empty($confirmPassword)){ 
        echo "Please fill all fields";
    } elseif (strlen($password) < 8){  #check if password contains of 8 characters 
        echo "Password must contain at least 8 characters!";

#check if password is the same 
    }elseif ($password !== $confirmPassword){
        echo "Passwords dont match";
    }elseif (!filter_var($email,FILTER_VALIDATE_EMAIL)){
       echo "Invalid email address!";
    
    }else {
        
        $password_hash = password_hash($_POST["password"], PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (username, email, password)
                VALUES (:username,:email, :password)";
        $stmt = $pdo->prepare($sql);
        
     try{ 
        $stmt->execute([
            ":username" => $username,
            ":email" => $email,
            ":password" => $password_hash
        ]);
     } catch (PDOException $e){
        error_log($e->getMessage());
        exit("Registration failed. Please try again.");
     }

  //Check if email already exists
        $sql = "SELECT id FROM users WHERE email = :email";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ":email" => $email
        ]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
         if($user){
                exit("This email is already registered!");
            }
        
           
        

        //Redirect to login page 

       header("Location: ./user.php?registered=1", true, 303);
       exit;

    }   
}

