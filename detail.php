<?php

require_once __DIR__ . "/database.php";

$id = $_GET["id"] ?? 0;

$sql = "SELECT * FROM products WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt ->execute([
    ":id" => $id
]);

$product = $stmt->fetch(PDO::FETCH_ASSOC);
$pageTitle = $product["name"] ?? "Product not found";
$pageCss = "detail_style.css";
include "includes/header.php";

?>

<main class = "detail-page">
    <?php if($product) { ?>
          <article class="product-detail">
            <div class="product-image">
                <img src="./images/<?php echo htmlspecialchars($product["image"]); ?>"
                     alt="<?php echo htmlspecialchars($product["name"]); ?>">
            </div>
            <div class="product-information">
                <h1><?php echo htmlspecialchars($product["name"]); ?></h1>
                <p class = "price">
                €<?php echo number_format($product["price"], 2, "," , "."); ?>
                </p>
                <p class="description"><?php echo htmlspecialchars($product["description"] ?? ""); ?>
                </p>
            <form action="./add_to_cart.php" method="POST">
                <input type="hidden" name="id" value="<?php echo (int)$product["id"]; ?>">    
                <button type = "submit" class = "button-add-to-cart">Add to Cart</button>
           </form>
           </div>
           </article>

<?php } else { ?>
    <p>Product not found </p>

<?php } ?>

</main>
<?php include "includes/footer.php"; ?>