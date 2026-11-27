<?php
session_start();

// Kontrollera om användaren är medlem
// is_member ska sättas i login.php efter kontroll mot databasen.
$isMember = !empty($_SESSION["is_member"]);

$products = [

    ["name" => "HGY Dam Hoodie", "price" => 499, "sale" => 399, "image" => "images/HGY Merch hoodie gray.png"],

    ["name" => "HGY Tanktop grå", "price" => 199, "sale" => 149, "image" => "images/HGY Merch tank gary.png"],

    ["name" => "HGY T-shirt grå", "price" => 249, "sale" => 199, "image" => "images/HGY Merch gray t-shirt.png"],

    ["name" => "HGY Sweatpants svart", "price" => 399, "sale" => 299, "image" => "images/HGY Merch swet pants.png"],

    ["name" => "HGY Sweatpants grå", "price" => 399, "sale" => 299, "image" => "images/HGY Merch gray pants.png"],

    ["name" => "HGY T-shirt svart", "price" => 249, "sale" => 199, "image" => "images/HGY Merch t-shirt svart.png"],

    ["name" => "HGY T-shirt svart classic", "price" => 249, "sale" => 199, "image" => "images/HGY Merch shirt svart.png"],

    ["name" => "HGY Sweatpants svart classic", "price" => 399, "sale" => 299, "image" => "images/HGY Merch pants b.png"],

    ["name" => "HGY Hoodie svart", "price" => 499, "sale" => 399, "image" => "images/HGY Merch hoodie.png"],

    ["name" => "HGY Tanktop svart", "price" => 199, "sale" => 149, "image" => "images/HGY Merch black tank.png"],

    ["name" => "HGY Water bottle", "price" => 150, "sale" => 99, "image" => "images/HGY Water.png"]

];
?>

<!DOCTYPE html>
<html lang="sv">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Rea - HGY Market</title>

    <link rel="stylesheet" href="css/style.css">
    <style>
.sale-banner {
    width: 100%;
    height: 50px;
    background: #eb0f0f;
    overflow: hidden;
    display: flex;
    align-items: center;
}

.sale-banner-track {
    display: flex;
    width: max-content;
    animation: hgy-rulla 15s linear infinite;
}

.sale-banner-content {
    display: flex;
    flex-shrink: 0;
    align-items: center;
}

.sale-banner-content span {
    color: white;
    font-size: 19px;
    font-weight: bold;
    white-space: nowrap;
    letter-spacing: 2px;
    padding-right: 50px;
}

@keyframes hgy-rulla {
    0% {
        transform: translateX(0);
    }
    100% {
        transform: translateX(-50%);
    }
}
</style>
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

    <nav aria-label="Huvudmeny">

        <a href="index.php">Hem</a>
        <a href="products.php">Produkter</a>
        <a href="rea.php">Rea</a>
        <a href="login.php">Logga in</a>

        <div class="nav-icons">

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

<div class="sale-banner" style="background-color: red; height: 50px;">
    <div class="sale-banner-track">

        <div class="sale-banner-content">
            <span> REA 25% av alla produkter</span>
            <span> REA 25% av alla produkter</span>
            <span> REA 25% av alla produkter</span>
            <span> REA 25% av alla produkter</span>
        </div>

        <div class="sale-banner-content">
            <span> REA 25% av alla produkter</span>
            <span> REA 25% av alla produkter</span>
            <span> REA 25% av alla produkter</span>
            <span> REA 25% av alla produkter</span>
        </div>

    </div>
</div>

<main>

   

    <?php if (!$isMember): ?>

      <section class="membership-message">

    <h2>Endast för medlemmar!</h2>

    <p>
        Upptäck våra exklusiva erbjudanden på HGY Merch.
    </p>

    <p>
        Bli medlem hos HGY Market och få tillgång till
        våra speciella medlemspriser!
    </p>

    <a href="register.php" class="membership-button">
        Bli medlem
    </a>

    <p>
        Redan medlem?
        <a href="login.php">Logga in här</a>
    </p>

</section>

    <?php else: ?>

        <section class="membership-welcome">

            <h2>Välkommen till medlemsrean!</h2>

            <p>Du är inloggad som medlem och kan ta del av våra rabatter.</p>

        </section>

    <?php endif; ?>


    <section class="products sales-products">

        <?php foreach ($products as $product): ?>

            <article class="product"

                data-name="<?php echo htmlspecialchars($product["name"], ENT_QUOTES, "UTF-8"); ?>"

                data-price="<?php echo $isMember ? $product["sale"] . " kr" : $product["price"] . " kr"; ?>"

                data-image="<?php echo htmlspecialchars($product["image"], ENT_QUOTES, "UTF-8"); ?>">

                <span class="sale-label">REA</span>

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


                <h2>
                    <?php echo htmlspecialchars($product["name"], ENT_QUOTES, "UTF-8"); ?>
                </h2>


                <div class="sale-prices">

                    <p class="old-price">
                        <?php echo $product["price"]; ?> kr
                    </p>

                    <p class="new-price">
                        <?php if ($isMember): ?>

                            <?php echo $product["sale"]; ?> kr

                        <?php else: ?>

                            <?php echo $product["price"]; ?> kr

                        <?php endif; ?>
                    </p>

                </div>


                <?php if ($isMember): ?>

                    <span class="member-label">MEDLEMSPRIS</span>

                    <button class="add-to-cart-button" type="button">
                        Köp nu
                    </button>

                <?php else: ?>

                    <span class="member-label">
                        BLI MEDLEM FÖR RABATT
                    </span>

                    <a href="register.php" class="add-to-cart-button">
                        Bli medlem
                    </a>

                <?php endif; ?>

            </article>

        <?php endforeach; ?>

    </section>

</main>


<footer>
    <p>© 2026 HGY Market</p>
</footer>


<script src="js/favorites.js"></script>
<script src="js/cart.js" defer></script>

</body>
</html>