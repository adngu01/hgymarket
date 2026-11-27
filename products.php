<?php
$products = [

 
    
    ["name" => "HGY Dam Hoodie", "price" => "499 kr", "image" => "images/HGY Merch hoodie gray.png"],
    ["name" => "HGY Tanktop grå", "price" => "199 kr", "image" => "images/HGY Merch tank gary.png"],
    ["name" => "HGY T-shirt grå", "price" => "249 kr", "image" => "images/HGY Merch gray t-shirt.png"],
    ["name" => "HGY Sweatpants svart", "price" => "399 kr", "image" => "images/HGY Merch swet pants.png"],
    ["name" => "HGY Sweatpants grå", "price" => "399 kr", "image" => "images/HGY Merch gray pants.png"],
    ["name" => "HGY T-shirt svart", "price" => "249 kr", "image" => "images/HGY Merch t-shirt svart.png"],
    ["name" => "HGY T-shirt svart classic", "price" => "249 kr", "image" => "images/HGY Merch shirt svart.png"],
    ["name" => "HGY Sweatpants svart classic", "price" => "399 kr", "image" => "images/HGY Merch pants b.png"],
    ["name" => "HGY Hoodie svart", "price" => "499 kr", "image" => "images/HGY Merch hoodie.png"],
    ["name" => "HGY Tanktop svart", "price" => "199 kr", "image" => "images/HGY Merch black tank.png"],
    ["name" => "HGY Water bottle", "price" => "150 kr", "image" => "images/HGY Water.png"]
];
?>

<!DOCTYPE html>
<html lang="sv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produkter - HGY Market</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h1>HGY Market</h1>

        <div class="nav-dropdown">
                <details>
                    <summary>HGY Merch</summary>
                    <ul class="dropdown-menu">
                        <li>
                            <details>
                                <summary>Dam</summary>
                                <ul class="dropdown-submenu">
                                    <li><a href="products.php">Hoodie</a></li>
                                    <li><a href="products.php">T-shirt</a></li>
                                    <li><a href="products.php">Sweatpants</a></li>
                                    <li><a href="products.php">Övriga kläder</a></li>
                                </ul>
                            </details>
                        </li>
                        <li>
                            <details>
                                <summary>Herr</summary>
                                <ul class="dropdown-submenu">
                                    <li><a href="products.php">Hoodie</a></li>
                                    <li><a href="products.php">T-shirt</a></li>
                                    <li><a href="products.php">Sweatpants</a></li>
                                    <li><a href="products.php">Övriga kläder</a></li>
                                </ul>
                            </details>
                        </li>
                    </ul>
                </details>
            </div>
        <nav>
            <a href="index.php">Hem</a>
            <a href="products.php">Produkter</a>
            <a href="rea.php">Rea</a>
            <a href="login.php">Logga in</a>
             <div class="nav-icons" aria-label="Varukorg och gillade varor">
                <a class="nav-icon" href="cart.php" aria-label="Varukorg">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M3 4h2l2.2 11.1a2 2 0 0 0 2 1.6h8.9a2 2 0 0 0 1.9-1.4L22 8H6"></path>
                        <circle cx="10" cy="20" r="1"></circle>
                        <circle cx="18" cy="20" r="1"></circle>
                    </svg>
                </a>
                <a class="nav-icon" href="favorites.php" aria-label="Gillade varor">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"></path>
                    </svg>
                </a>
            </div>
        </nav>
    </header>

    <main class="products">
        <?php foreach ($products as $product): ?>
           <article class="product"
    data-name="<?php echo htmlspecialchars($product["name"], ENT_QUOTES, "UTF-8"); ?>"
    data-price="<?php echo htmlspecialchars($product["price"], ENT_QUOTES, "UTF-8"); ?>"
    data-image="<?php echo htmlspecialchars($product["image"], ENT_QUOTES, "UTF-8"); ?>">

   <button class="favorite-button"
        type="button"
        aria-label="Lägg till bland gillade varor"
        aria-pressed="false">
    ♡
</button>
    <img
        class="product-image"
        src="<?php echo htmlspecialchars($product["image"], ENT_QUOTES, "UTF-8"); ?>"
        alt="<?php echo htmlspecialchars($product["name"], ENT_QUOTES, "UTF-8"); ?>"
    >

    <h2><?php echo htmlspecialchars($product["name"], ENT_QUOTES, "UTF-8"); ?></h2>

    <p class="product-price">
        <?php echo htmlspecialchars($product["price"], ENT_QUOTES, "UTF-8"); ?>
    </p>

   <button class="add-to-cart-button" type="button">
    Köp nu
</button>
</article>
        <?php endforeach; ?>
    </main>

    <footer>
        <p>© 2026 HGY Market</p>
    </footer>
    <script src="js/favorites.js"></script>
    <script src="js/cart.js" defer></script>
</body>
</html>
 