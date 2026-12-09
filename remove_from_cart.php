<?php

session_start();



//only allow POST requests
if($_SERVER["REQUEST_METHOD"] !== "POST"){
    http_response_code(405);
    exit("Method not allowed");

}

//get and validate the product ID
$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

if(!$id || $id < 1){
    exit("Invalid product ID");
}

//remove the product if it exists in the shopping cart
if(isset($_SESSION["cart"][$id])){
    unset($_SESSION["cart"][$id]);
}

header("Location: ./basket.php", true, 303);
exit;