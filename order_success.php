<?php 

session_start();

if(!isset($_SESSION["order"])){
    header("Location: ./basket.php");
    exit;
}

$order = $_SESSION["order"];
$fullnamee = $order["fullname"];
$orderItems = $order["items"];
$total = $order["total"];
$orderNumber = $order["order_number"];


$pageTitle = "Order Confirmation";
$pageCss = "order_success_style.css";

include "includes/header.php";


?>

<main class="order-success-page">
    <section class="success-container">
        <div class="success-icon">
            &#10003;
        </div>
        <h1> Thank you, <?php echo htmlspecialchars($fullnamee); ?></h1>
        <p class = "success-description">
            Your order has been successfully placed.
        </p>
        <div class="order-information">
            <h2>Order Information</h2>
            <div class="order-row">
                <span>Order number</span>
                <strong>#<?php echo(int)$orderNumber; ?></strong>
            </div>
        <div class="order-row">
            <span>Order status</span>
            <strong class ="order-status">Confirmed</strong>
        </div>
        <div class="order-products">
    <h3>Ordered Products</h3>

    <?php foreach ($orderItems as $item) { ?>
        <div class="order-product">
            <h4>
                <?php echo htmlspecialchars($item["name"]); ?>
            </h4>
            <div class="order-row">
                <span>
                    <?php echo (int)$item["quantity"]; ?>
                     €<?php echo number_format($item["price"], 2, ",", "."); ?>
                </span>
                <strong>
                    €<?php echo number_format($item["subtotal"], 2, ",", "."); ?>
                </strong>
            </div>
        </div>
    <?php } ?>
</div>
        <div class="order-row">
            <span> Total</span>
            <strong class="order-total">€<?php echo number_format($total, 2, ",", "."); ?>
            </strong>
     </div>
   </div>
  <div class="success-actions">
    <a href="./shop.php" class="continue-button">
        Continue Shopping
    </a>
    <a href="./index.php" class="home-link"> Back to Home </a>
  </div>
</section>

</main>
<?php include "includes/footer.php"; ?>
