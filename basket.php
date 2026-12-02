<?php

session_start();

require_once __DIR__ . "/database.php";

$cart = $_SESSION["cart"] ?? [];


$pageTitle = "Shopping Cart";
$pageCss = "basket_style.css";

include "includes/header.php";
?>


<main class="basket-page">
    <h1>Shopping Cart</h1>
    <?php if (empty($cart)){ ?>
        <p>Your cart is empty.</p>

        <a href ="./shop.php">Continue Shopping</a>
    
    <?php } else {?>
       <pre><?php print_r($cart); ?></pre>
       
    <?php } ?>
</main>

<?php include "includes/footer.php"; ?>