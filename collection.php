<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Collection</title>
    <link rel="icon" type="image/png" href="./assets/website_logo.png">
    <link rel="stylesheet" href="./style/style.css">
    <link rel="stylesheet" href="./style/collection.css">
</head>
<body>
    <?php include "includes/header.php"; ?>
    <main class="collection-page">
        <section class="collection-hero">
            <p class="collection-subtitle">
                EXPLORE DOTA SHOP
            </p>
            <h1>Our Collections</h1>
            <p class="collection-discription">
                Discover figures, clothing and accessories
                inspired by the world of Dota 2.
            </p>
        </section>
        <section class="collection-section">
            <div class="collection-grid">
                <article class="collection-card">
                    <img src="./images/drow_ranger.png" alt="Hero Figures">
                    <div class="collection-info">
                        <h2>Hero Figures</h2>
                        <p>
                            Collectible figures of your favorite Dota 2 heroes.
                        </p>
                        <a href="./shop.html#figures">Explore Collection</a>
                    </div>
                </article>
                <article class="collection-card">
                    <img src="./images/hoodie-terrorblade.png" alt="clothing">
                    <div class="collection-info">
                        <h2>Clothing</h2>
                        <p>Hoodies, shirts and gaming
                        apparel for Dota 2 fans.</p>
                        <a href="./shop.html#clothes">Explore Collection</a>
                    </div>
                </article>
                <article class="collection-card">
                    <img src="./images/blink-dagger.png" alt="accessories">
                    <div class="collection-info">
                        <h2>Accessories</h2>
                        <p>Mousepads, keychains, mugs
                        and exclusive accessories.</p>
                        <a href="shop.html#accessories">Explore Collection</a>
                    </div>
                </article>

            </div>
        </section>

        
    </main>
     <?php include "includes/footer.php"; ?>
</body>
</html>