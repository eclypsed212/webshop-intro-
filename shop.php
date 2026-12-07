<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="style/shop_style.css">
  <link rel="stylesheet" href="style/style.css">
  <link rel="icon" type="image/png" href="./assets/website_logo.png">
  <script src="./js/shop.js"></script>
  <title>Shop</title>
</head>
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
$pageStyle = "shop_style.css";
include "includes/header.php";
?>

    <main class="main shop-page">
      <section class = "section_1" id="figures">
        <h2>Figures (Premium Collection)</h2>
        <div class = "products-container">
          <?php foreach ($figures as $product) { ?>
        <article class = "products-card">
          <img src="./images/<?php echo htmlspecialchars($product["image"]); ?>"
               alt="<?php echo htmlspecialchars($product["name"]); ?>">

          <div class="products-info">
            <h3>
              <a href="./detail.php?id=<?php echo (int)$product["id"]; ?>">
              <?php echo htmlspecialchars($product["name"]); ?>
              </a>
            </h3>
            <p><?php echo htmlspecialchars($product["description"] ?? ""); ?></p>
            <p class="price">
              €<?php echo number_format($product["price"], 2, "," , "."); ?>
            </p>
            <button type="button">Add to Cart </button>
        </div>
        </article>
        <?php } ?>
       </div>
      </section>
      <section class="section_2" id="clothes">
        <h2>Clothes</h2>
        <div class = "products-container">
          <?php foreach($clothing as $product) {?>
          <article class = "products-card">
            <img src="./images/<?php echo htmlspecialchars($product["image"]); ?>"
                 alt="<?php echo htmlspecialchars($product["name"]); ?>">
            <div class ="products-info">
              <h3>
                <a href="./detail.php?id=<?php echo (int)$product["id"]; ?>">
              <?php echo htmlspecialchars($product["name"]); ?>
              </a>
              </h3>
              <p><?php echo htmlspecialchars($product["description"] ?? ""); ?></p>
              <p class="price">
                €<?php echo number_format($product["price"], 2, "," , "."); ?>
              </p>
              <button type="button">Add to Cart</button>
            </div>
        </article>
        <?php } ?>
     </div>
     </section>
     <section class="section_3" id="accessories">
        <h2>Accessories</h2>
        <div class="products-container">
          <?php foreach($accessories as $product) {?>
          <article class="products-card">
            <img src="./images/<?php echo htmlspecialchars($product["image"]); ?>" 
                 alt="<?php echo htmlspecialchars($product["name"]); ?>">
            <div class="products-info">
              <h3>
                <a href="./detail.php?id=<?php echo (int)$product["id"]; ?>">
              <?php echo htmlspecialchars($product["name"]); ?>
              </a>
              </h3>
              <p><?php echo htmlspecialchars($product["description"]); ?></p>
              <p class="price">
                €<?php echo number_format($product["price"], 2, "," , "."); ?>
                </p>
              <button>Add to Cart</button>
            </div>
          </article>
          <?php } ?>
        </div>
      </section>
    </main>
   <?php include "includes/footer.php"; ?>
</body>
</html>