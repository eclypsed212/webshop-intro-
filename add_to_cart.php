<?php


session_start();
require_once __DIR__ . "/database.php";

if($_SERVER["REQUEST_METHOD"] === "POST"){
    $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
    if(!$id || $id <1) {
        exit("Invalid product ID");
    }
    

    $sql = "SELECT id FROM products WHERE id =:id";
    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ":id" => $id
    ]);

    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if(!$product){
        exit("Product not found!");
    }

    if(!isset($_SESSION["cart"])){
        $_SESSION["cart"] = [];
     }

     if(isset($_SESSION["cart"][$id])){
        $_SESSION["cart"][$id]++;

     }else {
        $_SESSION["cart"][$id] = 1;
     }

    header("Location: ./basket.php", true, 303);
    exit;
}