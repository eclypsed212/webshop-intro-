<?php

session_start();

// Remove all products from the shopping cart
unset($_SESSION["cart"]);

header("Location: ./basket.php");

//stop the script
exit;