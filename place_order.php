<?php
require_once __DIR__ . "/database.php";
session_start();


if($_SERVER["REQUEST_METHOD"] !=="POST"){
    http_response_code(405);
    exit("Method not allowed ");
}

$fullname = trim($_POST["fullname"] ?? "");
$email = trim($_POST["email"] ?? "");
$address = trim($_POST["address"] ?? "");
$postcode = trim($_POST["postcode"] ?? "");
$city = trim($_POST["city"] ?? "");
$country = $_POST["country"] ?? "";


if ( empty($fullname) || 
     empty($email) ||
     empty($address) ||
     empty($postcode) ||
     empty($city) ||
     empty($country)){
        http_response_code(400);
        exit("Please fill all fields!");

     }
if (!filter_var($email, FILTER_VALIDATE_EMAIL)){
    http_response_code(400);
    exit("Invalid email address!");
}
if (!in_array($country, ["NL", "BE", "DE"], true)){
    http_response_code(400);
    exit("Invalid country!");
}

$cart = $_SESSION["cart"] ?? [];

if(empty($cart)){
    http_response_code(400);
    exit("Your cart is empty!");
}


$ids  = array_keys($cart);

$placeholders = implode(",", array_fill(0, count($ids), "?"));

//Get product information and prices from the database
$sql = "SELECT * FROM products WHERE id IN ($placeholders)";

//Use a prepared statement to prevent SQL injection
$stmt = $pdo->prepare($sql);
$stmt->execute($ids);

$products = $stmt->fetchAll(PDO::FETCH_ASSOC);


//Check if all products are still available in the database
if (count($products) !== count($ids)){
    http_response_code(400);
    exit("Some products are unavailable");
}


//initialize the total price and order items array
$total = 0;
$orderItems =[];

//Calculate the price of each product in the cart
foreach($products as $product){
     //get the quantity and calculate the subtotal
    $quantity = $cart[$product["id"]];
    $subtotal = $product["price"] * $quantity;
    //add the subtotal to the total order price
    $total += $subtotal;
    //save product information in the order items array
    $orderItems[] = [
        "name" => $product["name"],
        "price" => $product["price"],
        "quantity" => $quantity,
        "subtotal" => $subtotal
    ];
}



$orderNumber = random_int(100000, 999999);
$sql = "INSERT INTO orders 
        (order_number, fullname, email, address, postcode, city, country, items, total)
        VALUES 
        (:order_number,:fullname, :email, :address, :postcode, :city, :country, :items, :total)";


$stmt = $pdo->prepare($sql);

$stmt->execute([
    ":fullname" => $fullname,
    ":email" => $email,
    ":address" => $address,
    ":postcode" => $postcode,
    ":city" => $city,
    ":country" => $country,
    ":items" => json_encode($orderItems),
    ":total" => $total,
    ":order_number" => $orderNumber
]);

//save the order information in the session
$_SESSION["order"] = [
    "fullname" => $fullname,
    "items" => $orderItems,
    "total" => $total,
    "order_number" => $orderNumber
];
//clear the shopping cart after placing the order
unset($_SESSION["cart"]);
header("Location: ./order_success.php", true, 303);
exit;