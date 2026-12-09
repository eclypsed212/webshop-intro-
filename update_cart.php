<?php
session_start();


//Only allow POST requests
if($_SERVER["REQUEST_METHOD"] !== "POST"){
    http_response_code(405);
    exit("Method not allowed");

}

// Get the product ID and the selected action
$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
$action = $_POST["action"] ?? "";

//Validate the product ID
if(!$id || $id < 1){
    exit("Invalid product ID");
}

//check if the product exists in the shopping cart
if(!isset($_SESSION["cart"][$id])){
    exit("Product not found in cart");
}

//increase the product quantity
if($action === "increase"){

 //limit the maximum quantity to 99
    if($_SESSION["cart"][$id] < 99){
        $_SESSION["cart"][$id] ++;
    }
}elseif ($action ==="decrease"){
    //decrease the quantity but keep at least one item
     if($_SESSION["cart"][$id] > 1){
        $_SESSION["cart"][$id] --;
    }
}else {
    //stop the script if the action is invalid
    exit("Invalid action");

}

header("Location: ./basket.php", true,303);
exit;