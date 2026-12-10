<?php

session_start();

//check the request metthod

if($_SERVER["REQUEST_METHOD"] !== "POST"){
    http_response_code(405);

    exit("Meethod not allowed!");
}

//remove user information from the session

unset($_SESSION["user_id"]);
unset($_SESSION["username"]);
unset($_SESSION["email"]);

//regenerate the session ID

session_regenerate_id(true);

header("Location: ./user.php", true, 303);
exit;