
<?php 
require_once __DIR__ . "/database.php";
$sql = "SELECT * FROM products WHERE category = :category";
$stmt = $pdo->prepare($sql);


//figures 
$stmt->execute([":category" => "figures"]);
$figures = $stmt->fetchAll(PDO::FETCH_ASSOC);

//clothing
$stmt->execute([":category" => "clothing"]);
$clothing = $stmt->fetchAll(PDO::FETCH_ASSOC);

//accessories
$stmt->execute([":category" => "accessories"]);
$accessories = $stmt->fetchAll(PDO::FETCH_ASSOC);

$pageTitle = "Shop";
$pageCss = "shop_style.css";
include "includes/header.php";
?>

    <main class="main shop-page">
      <section class = "section_1" id="figures">
        <h2>Figures (Premium Collection)</h2>
        <div class = "products-container">
          <?php foreach ($figures as $product) { ?>
        <article class = "products-card">
          <a class="products-link" href="./detail.php?id=<?php echo (int) $product["id"];?>">
          <img src="./images/<?php echo htmlspecialchars($product["image"]); ?>"
               alt="<?php echo htmlspecialchars($product["name"]); ?>">
          <div class="products-info">
            <h3>
              <?php echo htmlspecialchars($product["name"]); ?>
           </h3>
            <p><?php echo htmlspecialchars($product["description"] ?? ""); ?></p>
            <p class="price">
              €<?php echo number_format($product["price"], 2, "," , "."); ?>
            </p>
         </div>
        </a>
        <form action="./add_to_cart.php" method="POST" class="product-cart-form">
          <input type="hidden" name="id" value="<?php echo (int)$product["id"]; ?>">
            <button type="submit">Add to Cart </button>
        </form>
        </article>
        <?php } ?>
       </div>
      </section>
      <section class="section_2" id="clothes">
        <h2>Clothes</h2>
        <div class = "products-container">
          <?php foreach($clothing as $product) {?>
          <article class = "products-card">
            <a class = "products-link" href="./detail.php?id=<?php echo (int)$product["id"];?>">
            <img src="./images/<?php echo htmlspecialchars($product["image"]); ?>"
                 alt="<?php echo htmlspecialchars($product["name"]); ?>">
            <div class ="products-info">
              <h3>
              <?php echo htmlspecialchars($product["name"]); ?>
              </h3>
              <p><?php echo htmlspecialchars($product["description"] ?? ""); ?></p>
              <p class="price">
                €<?php echo number_format($product["price"], 2, "," , "."); ?>
              </p>
            </div>
           </a>
              <form action="./add_to_cart.php" method="POST" class="product-cart-form">
                <input type="hidden" name="id" value="<?php echo (int)$product["id"]; ?>">
              <button type="submit">Add to Cart</button>
             </form>
        </article>
        <?php } ?>
     </div>
     </section>
     <section class="section_3" id="accessories">
        <h2>Accessories</h2>
        <div class="products-container">
          <?php foreach($accessories as $product) {?>
          <article class="products-card">
            <a class="products-link" href="./detail.php?id=<?php echo (int) $product["id"];?>">
            <img src="./images/<?php echo htmlspecialchars($product["image"]); ?>" 
                 alt="<?php echo htmlspecialchars($product["name"]); ?>">
            <div class="products-info">
              <h3>
              <?php echo htmlspecialchars($product["name"]); ?>
              </h3>
              <p><?php echo htmlspecialchars($product["description"] ?? ""); ?></p>
              <p class="price">
                €<?php echo number_format($product["price"], 2, "," , "."); ?>
                </p>
            </div>
              <form action="./add_to_cart.php" method="POST" class="product-cart-form">
                <input type="hidden" name="id" value="<?php echo (int)$product["id"]; ?>">
              <button type="submit">Add to Cart</button>
            </a>
             </form>
        
          </article>
          <?php } ?>
        </div>
      </section>
    </main>
   <?php include "includes/footer.php"; ?>
</body>
</html>