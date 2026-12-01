<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="style/shop_style.css">
  <link rel="stylesheet" href="style/style.css">
  <link rel="icon" type="image/png" href="./icons/website_logo.png">
  <script src="./js/shop.js"></script>
  <title>Shop</title>
</head>
<?php 
require_once __DIR__ . "/database.php";
$sql = "SELECT * FROM products";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
print_r($products);

?>
<?php include "includes/header.php"; ?>
<body>
    <main class="main shop-page">
      <section class = "section_1" id="figures">
        <h2>Figures (Premium Collection)</h2>
        <div class = "products-container">
          <article class="products-card drow-ranger">
                <img src="./images/drow_ranger.png" alt="Drow-ranger">
                <div class="products-info">
                    <h3>Drow Ranger Figure</h3>
                    <p>Premium collectible figure</p>
                    <p class = "price">€249,99</p>
                    <button type = "button" class="add-to-cart" data-id = "1" data-name="drow-ranger" data-price="249,99">Add to Cart </button>
                </div>
            </article>
            <article class="products-card frog">
                <img src="./images/frog.png" alt="frog">
                <div class="products-info">
                    <h3>Frog Dota2</h3>
                    <p>Small collectible figure</p>
                    <p class="price">€59,99</p>
                    <button type="button" data-id="2" data-name="frog" data-price="59,99">Add to Cart</button>
                </div>
            </article>
            <article class = "products-card shadow_fiend">
               <img src="./images/shadow_fiend.png" alt="shadow_fiend">
            <div class = "products-info">
              <h3>Shadowfiend Figure</h3>
              <p>Premium collectible figure</p>
              <p class="price">€349,99</p>
              <button type = "button" data-id="3" data-name="shadow_fiend" data-price="349,99">Add to Cart</button>
            </div>
            </article>
             <article class="products-card faceless_void">
              <img src="./images/faceless_void.png" alt="faceless_void">
              <div class="products-info">
                <h3>Faceless Void</h3>
                <p>Premium collectible figure</p>
                <p class="price">€249,99</p>
                <button type = "button"data-id="4" data-name="faceless_void" data-price="249,99">Add to Cart</button>
              </div>
            </article>
            <article class="products-card tinker">
              <img src="./images/tinker.png" alt="tinker">
            <div class="products-info tinker">
              <h3>Tinker</h3>
              <p>Premium collectible figure</p>
              <p class="price">€249,99</p>
              <button type="button" data-id="5" data-name="tinker" data-price="249,99">Add to Cart</button>
            </div>
            </article>
            <article class="products-card invoker">
              <img src="./images/invoker.png" alt="invoker">
              <div class="products-info invoker">
                <h3>Invoker</h3>
                <p>Premium collectible figure</p>
                <p class="price">€369,99</p>
                <button type="button" data-id="6" data-name="invoker" data-price="369,99">Add to Cart</button>
              </div>
            </article>
            <article class = "products-card arc_warden">
              <img src="./images/arc_warden.png" id = "arc_warden">
              <div class="products-info arc-warden">
              <h3>Arc Warden</h3>
              <p>Premium collectible figure</p>
              <p class="price">€369,99</p>
              <button type="button" data-id="7" data-name="arc_warden" data-price="369,99">Add to Cart</button>
            </article>
            <article class = "products-card quin-of-pain">
              <img src="./images/quin-of-pain.png" id = "quin_of_pain">
              <div class="products-info quin-of-pain">
              <h3>Quin of Pain</h3>
              <p>Premium collectible figure</p>
              <p class="price">€369,99</p>
              <button type="button" data-id="8" data-name="quin_of_pain" data-price="369,99">Add to Cart</button>
            </article>
            <article class = "products-card earthshaker">
              <img src="./images/earthshaker.png" id = "earthshaker">
              <div class="products-info earthshaker">
              <h3>Earthshaker</h3>
              <p>Premium collectible figure</p>
              <p class="price">€369,99</p>
              <button type="button" data-id="9" data-name="earthshaker" data-price="369,99">Add to Cart</button>
            </article>
        </div>
      </section>
      <section class="section_2" id="clothes">
        <h2>Clothes</h2>
        <div class = "products-container">
          <article class = "products-card">
            <img src="./images/hoodie-terrorblade.png" id="hoodie-terrorblade">
            <div class ="products-info">
              <h3>Terrorblade Zip-Hoodie</h3>
              <p>Black zip-hoodie with detailed Terrorblade artwork.</p>
              <p class="price">€35,99</p>
              <button type="button">Add to Cart</button>
            </div>

        </article>
        <article class = "products-card">
          <img src="./images/longsleeve-nightstalker.png" id="longsleeve-nightstalker">
          <div class ="products-info">
            <h3>Night Stalker Long-Sleeve</h3>
            <p>Dark long-sleeve shirt with Night Stalker design.</p>
            <p class="price">€19,00</p>
            <button>Add to Cart</button>

          </div>

        </article>
        <article class = "products-card">
          <img src="./images/hoodie.jpg" id="hoodie">
          <div class ="products-info">
            <h3>Dota 2 Zip-Hoodie (The International)</h3>
            <p>Classic zip-hoodie featuring The International logo.</p>
            <p class="price">€46,99</p>
            <button>Add to Cart</button>

          </div>

        </article>
        <article class = "products-card">
          <img src="./images/red-zip.png" id="red-zip">
          <div class ="products-info">
            <h3>Red-Zip with Emblem Of Aegis</h3>
            <p>Black and red zip-up jacket with Aegis emblem.</p>
            <p class="price">€49,99</p>
            <button>Add to Cart</button>

          </div>

        </article>
        <article class = "products-card">
          <img src="./images/spectre_x_ph_hoodie.png" id="spectre_x_ph_hoodie">
          <div class ="products-info">
            <h3>Spectre x Phantom Assasin Zip-Hoodie</h3>
            <p>Black zip-hoodie featuring Spectre and Phantom Assassin artwork.</p>
            <p class="price">€34,99</p>
            <button>Add to Cart</button>

          </div>

        </article>
        <article class = "products-card">
          <img src="./images/templar_assasin_t-shirt.png" id="templar_assasin_t-shirt">
          <div class ="products-info">
            <h3>Templar Assasin T-Shirt</h3>
            <p>Black T-shirt with detailed Templar Assassin artwork.</p>
            <p class="price">€20,99</p>
            <button>Add to Cart</button>

          </div>

        </article>
        </div>
        
      </section>
      <section class="section_3" id="accessories">
        <h2>Accessories</h2>
        <div class="products-container">
          <article class="products-card">
            <img src="./images/blink-dagger.png" alt="dagger">
            <div class="products-info">
              <h3>Blink Dagger Keychain</h3>
              <p>Blue glowing fantasy blade keychain with detailed engravings.</p>
              <p class="price">€12,99</p>
              <button>Add to Cart</button>
            </div>

          </article>
          <article class="products-card">
            <img src="./images/gold_keycharm.png" alt="gold_keycharm">
            <div class="products-info">
              <h3>Keychain with Rune of Gold</h3>
              <p>Small keychain with a gold rune for your backpack</p>
              <p class="price">€25,99</p>
              <button>Add to Cart</button>
            </div>

          </article>
          <article class="products-card">
            <img src="./images/pad_phantom_lancer.png" alt="pad_phantom_lancer">
            <div class="products-info">
              <h3>Phantom-Lancer gaming mousepad</h3>
              <p>XL gaming mousepad featuring Phantom Lancer artwork in dark purple tones.</p>
              <p class="price">€35,99</p>
              <button>Add to Cart</button>
            </div>

          </article>
          <article class="products-card">
            <img src="./images/pad_dark_willow.png" alt="pad_dark_willow">
            <div class="products-info">
              <h3>Dark Willow gaming mousepad</h3>
              <p>XL gaming mousepad with colorful Dark Willow artwork and cherry blossoms.</p>
              <p class="price">€35,99</p>
              <button>Add to Cart</button>
            </div>

          </article>
          <article class="products-card">
            <img src="./images/naga-siren-cup.png" alt="naga-siren-cup">
            <div class="products-info">
              <h3>Naga-Siren Cup</h3>
              <p>Ceramic Cup featuring a funny Naga-Siren meme design.</p>
              <p class="price">€20,99</p>
              <button>Add to Cart</button>
            </div>

          </article>
          <article class="products-card">
            <img src="./images/dota2-poster.png" alt="dota2-poster">
            <div class="products-info">
              <h3>Terrorblade poster</h3>
              <p>Dark fantasy Dota 2 poster featuring powerful Terrorblade artwork.</p>
              <p class="price">€15,99</p>
              <button>Add to Cart</button>
            </div>
          </article>
        </div>
      </section>
    </main>

   <?php include "includes/footer.php"; ?>
</body>
</html>