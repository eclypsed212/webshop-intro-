<?php

session_start();

require_once __DIR__ . "/database.php";

$cart = $_SESSION["cart"] ?? [];

if(!empty($cart)){
    $ids = array_keys($cart);
    $placeholders = implode(",", array_fill(0, count($ids), "?"));

    $sql = "SELECT * FROM products WHERE id IN ($placeholders)";
    $stmt = $pdo->prepare($sql);
    $stmt -> execute($ids);
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
}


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
       <div class = "bsket-container">
        <?php foreach ($products as $product) {?>
              <article class="basket-item">
                <img src="./images/<?php echo htmlspecialchars($product["image"]); ?>"
                    alt="<?php echo htmlspecialchars($product["name"]); ?>">

                <div class = "basket-info">
                    <h2><?php echo htmlspecialchars($product["name"]); ?></h2>
                    <p class="price">
                          €<?php echo number_format($product["price"], 2, "," , "."); ?>
                    </p>
                    <p class = "quantity">
                        Quantity: <?php echo $cart[$product["id"]]; ?>
                    </p>
                   </div>
               </article>
            <?php } ?>
        </div>
       <?php } ?>
</main>

<?php include "includes/footer.php"; ?>