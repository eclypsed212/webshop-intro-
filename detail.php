<?php


//Connect to the database
require_once __DIR__ . "/database.php";


//Get the product ID from the URL
$id = $_GET["id"] ?? 0;


//Find the product in the database by its ID
$sql = "SELECT * FROM products WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt ->execute([
    ":id" => $id
]);


//Get the product information as an associative array
$product = $stmt->fetch(PDO::FETCH_ASSOC);

//Set the page title and stylesheet
$pageTitle = $product["name"] ?? "Product not found";
$pageCss = "detail_style.css";
include "includes/header.php";

?>

<main class = "detail-page">
    
    <?php if($product) { // Display product details if the product exists ?>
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