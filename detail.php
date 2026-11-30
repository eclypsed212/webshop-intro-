<?php

require_once __DIR__ . "/database.php";

$id = $_GET["id"] ?? 0;

$sql = "SELECT * FROM products WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt ->execute([
    ":id" => $id
]);

$product = $stmt->fetch(PDO::FETCH_ASSOC);

?>

<?php if ($product){ ?>
   <h1><?php echo htmlspecialchars($product["name"]); ?></h1>
   <p><?php echo htmlspecialchars($product["price"]); ?> €</p>
   <p><?php echo htmlspecialchars($product["description"]); ?></p>


<?php } else { ?>
    <p>Product not found </p>

<?php } ?>

