<?php

session_start();

require_once __DIR__ . "/database.php";

$cart = $_SESSION["cart"] ?? [];
$products = [];
$total = 0;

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
    <div class = "basket-layout">
       <div class = "basket-container">
        <?php foreach ($products as $product) {
            $quantity = $cart[$product["id"]];
            $subtotal = $product["price"] * $quantity;
            $total += $subtotal;
            
            ?>
              <article class="basket-item">
                <img src="./images/<?php echo htmlspecialchars($product["image"]); ?>"
                    alt="<?php echo htmlspecialchars($product["name"]); ?>">

                <div class = "basket-info">
                    <h2><?php echo htmlspecialchars($product["name"]); ?></h2>
                    <p class="price">
                          €<?php echo number_format($product["price"], 2, "," , "."); ?>
                    </p>
                    <form action="./update_cart.php" method="POST" class="quantity-form">
                        <input type="hidden" name="id"
                               value="<?php echo (int)$product["id"]; ?>">
                        <button type="submit" name="action" value="decrease"> - </button>
                        <span class="quantity">
                            <?php echo $quantity; ?>
                        </span>
                        <button type="submit" name="action" value="increase"> + </button>
                     </form>

                    <p class = "subtotal">
                        Subtotal:   €<?php echo number_format($subtotal, 2, "," , "."); ?>
                    </p>
                    <form action="./remove_from_cart.php" method = "POST">
                        <input type="hidden" name ="id"
                               value ="<?php echo (int)$product["id"]; ?>">
                        <button type="submit" class="remove-button">
                            Remove
                        </button>
                    </form>
                   </div>
               </article>
            <?php } ?>
              </div>
            <div class = "order-summary">
                <h2>Order</h2>
                <p>Total Items:<?php echo array_sum($cart); ?></p>
                <p class = "total">
                    Total:€<?php echo number_format($total, 2, "," , "."); ?>
                </p>
                <button type = "button" class = "checkout-button">
                    Checkout
                </button>
                
        </div>
    </div>
       <?php } ?>
</main>

<?php include "includes/footer.php"; ?>