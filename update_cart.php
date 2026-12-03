<?php
session_start();


if($_SERVER["REQUEST_METHOD"] !== "POST"){
    http_response_code(405);
    exit("Method not allowed");

}

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
$action = $_POST["action"] ?? "";

if(!$id || $id < 1){
    exit("Invalid product ID");
}

if(!isset($_SESSION["cart"][$id])){
    exit("Product not found in cart");
}
if($action === "increase"){
    if($_SESSION["cart"][$id] < 99){
        $_SESSION["cart"][$id] ++;
    }
}elseif ($action ==="decrease"){
     if($_SESSION["cart"][$id] > 1){
        $_SESSION["cart"][$id] --;
    }
}else {
    exit("Invalid action");

}

header("Location: ./basket.php", true,303);
exit;