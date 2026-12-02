<?php


session_start();

if($_SERVER["REQUEST_METHOD"] === "POST"){
    $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
    if(!$id || $id <1) {
        exit("Invalid product ID");
    }
    echo "Product ID: " . $id;
}