<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="./style/style.css?v=<?php echo filemtime(__DIR__ . '/../style/style.css'); ?>">
    <?php if (!empty($pageCss)) { ?>
        <link rel="stylesheet" href="./style/<?php echo htmlspecialchars($pageCss); ?>">
    <?php } ?>
    <link rel="stylesheet" href="./style/style.css?v=<?php echo filemtime(__DIR__ . '/../style/style.css'); ?>">
    <link rel="icon" type="image/png" href="./assets/website_logo.png">
    <script src="./js/js.js"></script>
    <title>Dota SHOP</title>
  </head>
  <body>
<header class="header">
      <h1 class="head-text"><a href="index.php">Dota SHOP</a></h1>
      <nav class="navigation">
        <ul class="nav-list">
          <li class="style_list"><a href="./index.php">Home</a></li>
          <li class="style_list"><a href="./shop.php">Shop</a></li>
          <li class="style_list"><a href="./collection.php">Collection</a></li>
          <li class="style_list"><a href="./about.php">About</a></li>
        </ul>
      </nav>
      <div class="header-actions">
        <form class="search-form" role="search">
          <input
            class="search_field"
            type="search"
            placeholder="Search Products"
            aria-label="Search Products"
          />
          <button class="search" type="submit">Search</button>
        </form>
        <a class="" href="basket.php">
          <img
            class="basket"
            src="./assets/index1/shopping-cart.svg"
            alt="icon of basket"
          />
        </a>
        <a class="" href="user.php">
          <img
            class="account"
            src="./assets/index1/user.svg"
            alt="icon of account icon "
          />
        </a>
      </div>
    </header>
