<?php 


$pageTitle = "Order Confirmation";
$pageCss = "order_success.css"

include "include/header.php";


?>

<main class="order-success-page">
    <section class="success-container">
        <div>
            &#10003;
        </div>
        <h1> Thank you foor your order!</h1>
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
            <strong class="order-total"> 249,99</strong>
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
