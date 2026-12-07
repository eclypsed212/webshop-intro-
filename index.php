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
            <article class="products-card drow-ranger">
                <img src="./images/drow_ranger.png" alt="Drow-ranger">
                <div class="products-info">
                <a href ="./products.php" class = "products-link">
                    <h3>Drow Ranger Figure</h3>
                    <p>Premium collectible figure</p>
                    </a>
                    <p class = "price">€249,99</p>          
                    <button type = "button">Add to Cart </button>
                </div>
            </article>
            <article class="products-card frog">
                <img src="./images/frog.png" alt="frog">
                <div class="products-info">
                    <h3>Frog Dota2</h3>
                    <p>Small collectible figure</p>
                    <p class="price">€59,99</p>
                    <button type="button">Add to Cart</button>
                </div>
            </article>
            <article class="products-card hoodie ">
                <img src="./images/hoodie.jpg" alt="hoodie"> 
                <div class = "products-info">
                    <h3>Zip-Hoodie (The International Dota 2)</h3>
                    <p>Zip-Hoodie with print of The International Dota 2(Merch)</p>
                    <p class = "price">€45,99</p>
                    <button type="button">Add to Cart</button>
                </div>   
            </article>
            <article class="products-card keychain">
              <img src="./images/gold_keycharm.png" alt="gold">
              <div class="products-info">
                <h3>Keychain with a gold rune</h3>
                <p>Small keychain with a gold rune for your backpack</p>
                <p class="price">€25,99</p>
                <button type = "button">Add to Cart</button>
              </div>
            </article>
            <article class = "products-card shadow_fiend">
               <img src="./images/shadow_fiend.png" alt="shadow_fiend">
            <div class = "products-info">
              <h3>Shadowfiend Figure</h3>
              <p>Premium collectible figure</p>
              <p class="price">€349,99</p>
              <button type = "button">Add to Cart</button>
            </div>
            </article>
        </div>
      </section>
    </main>
    <?php include "includes/footer.php";?>
  </body>
</html>
