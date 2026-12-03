<?php

session_start();

if($_SERVER["REQUEST_METHOD"] !== "POST"){
    http_response_code(405);
    exit("Method not allowed");

}

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

if(!$id || $id < 1){
    exit("Invalid product ID");
}

if(isset($_SESSION["cart"][$id])){
    unset($_SESSION["cart"][$id]);
}

header("Location: ./basket.php", true, 303);
exit;