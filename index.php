    <?php 
    require_once __DIR__ . "/database.php";
    $sql = "SELECT * FROM products WHERE image IN (?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
      "drow_ranger.png",
      "frog.png",
      "hoodie.jpg",
      "gold_keycharm.png",
      "shadow_fiend.png"
    ]);

    $featuredProducts = $stmt->fetchAll(PDO::FETCH_ASSOC);
    


    $pageTitle = "Dota SHOP";
    include "includes/header.php";
    ?>
    <main class="main">
      <section class="hero">
        <div class="hero-content">
          <h2 class="content-text"> Dota 2 Collectibles & Accessories</h2>
          <p>
            Discover figures, clothing and accessories from your favorite Dota 2
            heroes
          </p>
          <button class = "shop-button" type="button"><a href="./shop.php">Shop Now</a></button>
        </div>
        <div class="hero-image">
          <img src="./images/main_walpaper.png" alt="wallpaper-image" />
        </div>
      </section>
      <section class = "categories"> 
        <div class = "figures">
            <img src = "./assets/index1/figur.svg" alt = "icon of figures">
            <span>Figures</span>
        </div>
        <div class = "accessories">
            <img src = "./assets/index1/accessories.svg" alt = "icon of accessories">
            <span>Accessories</span>

        </div>
        <div class = "clothing">
            <img src = "./assets/index1/clothing.svg" alt = "icon of clothing">
            <span>Clothing</span>
        </div>
      </section>
      <section class = "featured">
        <h2 >Featured Items</h2>
        <div class = "products-container">
          <?php foreach ($featuredProducts as $product) { ?>
        <article class="products-card">
          <a class="products-link" href="./detail.php?id=<?php echo (int)$product["id"]; ?>"
              aria-label="<?php echo htmlspecialchars($product["name"]); ?>" >
            <img src="./images/<?php echo htmlspecialchars($product["image"]); ?>"
                  alt="<?php echo htmlspecialchars($product["name"]); ?>">
                <div class="products-info">
                  <h3>
                    <?php echo htmlspecialchars($product["name"]); ?>
                  </h3>
                   <p>
                    <?php echo htmlspecialchars($product["description"] ?? ""); ?>
                   </p>
            <p class="price">
              €<?php echo number_format($product["price"], 2, ",", "."); ?>
           </p>
     </div>
  </a>
   <form action="./add_to_cart.php" method="POST" class="product-cart-form">
      <input type ="hidden" name="id"
             value="<?php echo (int)$product["id"]; ?>">
      <button type="submit"> Add to cart</button>
  </form>
  </article>
  <?php } ?>
  </div>
  </section>
    </main>
    <?php include "includes/footer.php";?>
  </body>
</html>
