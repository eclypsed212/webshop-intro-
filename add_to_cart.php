<?php


//start the session and connect to the database
session_start();
require_once __DIR__ . "/database.php";


//only process POST requests
if($_SERVER["REQUEST_METHOD"] === "POST"){
    //get and validate the product ID
    $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
    if(!$id || $id <1) {
        exit("Invalid product ID");
    }
    
    //check if the product exists in the database
    $sql = "SELECT id FROM products WHERE id =:id";
     //use a prepared statement to prevent SQL injection
    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ":id" => $id
    ]);

    //get the product from the database
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
    
     //stop the script if the product does not exist
    if(!$product){
        exit("Product not found!");
    }
    //create an empty cart if it does not exist
    if(!isset($_SESSION["cart"])){
        $_SESSION["cart"] = [];
     }
      //Increase the quantity if the product is already in the cart
     if(isset($_SESSION["cart"][$id])){
        $_SESSION["cart"][$id]++;

     }else {
        //add a new product with a quantity of one
        $_SESSION["cart"][$id] = 1;
     }

    header("Location: ./basket.php", true, 303);
    exit;
}