<?php 

session_start();

if(!isset($_SESSION["order_total"])){
    header("Location: ./basket.php");
    exit;
}
$total = $_SESSION["order_total"];

$pageTitle = "Order Confirmation";
$pageCss = "order_success_style.css";

include "includes/header.php";


?>

<main class="order-success-page">
    <section class="success-container">
        <div class="success-icon">
            &#10003;
        </div>
        <h1> Thank you for your order!</h1>
        <p class = "success-description">
            Your order has been successfully placed.
        </p>
        <div class="order-information">
            <h2>Order Information</h2>
            <div class="order-row">
                <span>Order number</span>
                <strong>#0001</strong>
            </div>
        <div class="order-row">
            <span>Order status</span>
            <strong class ="order-status">Confirmed</strong>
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
