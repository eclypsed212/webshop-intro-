<?php

session_start();


require_once __DIR__ . "/database.php";


//get the shopping cart from the session
$cart = $_SESSION["cart"] ?? [];
$products = [];
$total = 0;


//get product information if the cart is not empty
if(!empty($cart)){
     //get all product IDs from the cart
    $ids = array_keys($cart);
    //create SQL placeholders for each product ID
    $placeholders = implode(",", array_fill(0, count($ids), "?"));
     //Get all products from the database using a prepared statement
    $sql = "SELECT * FROM products WHERE id IN ($placeholders)";
    $stmt = $pdo->prepare($sql);
    $stmt -> execute($ids);
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
}


//set the page title and stylesheet
$pageTitle = "Shopping Cart";
$pageCss = "basket_style.css";

include "includes/header.php";
?>


<main class="basket-page">
    <h1>Shopping Cart</h1>
    <?php if (empty($cart)){ // Display a message if the shopping cart is empty ?>
        <p>Your cart is empty.</p>

        <a href ="./shop.php">Continue Shopping</a>
    
    <?php } else {?>
    <div class = "basket-layout">
       <div class = "basket-container">
         
        <?php foreach ($products as $product) { // Display each product in the shopping cart

         // Get the product quantity and calculate its subtotal
            $quantity = $cart[$product["id"]]; 
            $subtotal = $product["price"] * $quantity;
            // Add the subtotal to the total order price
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
                <button type = "button" class = "checkout-button" id= "checkout-button" aria-expanded = "false" aria-controls="checkout-panel">
                    Checkout
                </button>
                <div class="checkout-panel" id= "checkout-panel" inert >
                    <div class="checkout-content">
                    <form action="./place_order.php" method="POST" class="checkout-form">
                        <h2>Shipping Information</h2>
                        <label for="fullname"> Full Name</label>
                        <input type="text" id="fullname" name="fullname" required>
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" required>
                        <label for= "address">Address</label>
                        <input type= "text" id="address" name= "address">

                        <label for="postcode">Postal Code</label>
                        <input type="text" id= "postcode" name="postcode" required>
                        <label for="city">City</label>
                        <input type="text" id="city" name="city" required>
                        <label for="country">Country</label>
                        <select id="country" name="country">
                            <option value="NL">Netherlands</option>
                            <option value="BE">Belgium</option>
                            <option value="DE">Germany</option>
                        </select>
                        <button type="submit" class="place-order-button">Place Order</button>
                     </form>
                    </div>
               </div>
        </div>
    </div>
       <?php } ?>
</main>
<script src= "./js/basket.js"></script>

<?php include "includes/footer.php"; ?>