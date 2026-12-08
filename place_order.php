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

$sql = "SELECT * FROM products WHERE id IN ($placeholders)";

$stmt = $pdo->prepare($sql);
$stmt->execute($ids);

$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (count($products) !== count($ids)){
    http_response_code(400);
    exit("Some products are unavailable");
}

$total = 0;
$orderItems =[];
foreach($products as $product){
    $quantity = $cart[$product["id"]];
    $subtotal = $product["price"] * $quantity;
    $total += $subtotal;

    $orderItems[] = [
        "name" => $product["name"],
        "price" => $product["price"],
        "quantity" => $quantity,
        "subtotal" => $subtotal
    ];
}

$_SESSION["order"] = [
    "fullname" => $fullname,
    "items" => $orderItems,
    "total" => $total
];
unset($_SESSION["cart"]);
header("Location: ./order_success.php", true, 303);
exit;