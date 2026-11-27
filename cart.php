<!DOCTYPE html>

<html lang="sv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Din varukorg hos HGY Market.">
    <title>Varukorg - HGY Market</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="js/cart.js" defer></script>
</head>
<body>

<header>
    <h1>HGY Market</h1>

    <nav aria-label="Huvudmeny">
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

<main class="cart-page">

    <section class="cart-container">

        <h2>Din varukorg</h2>

        <p id="cart-empty">
            Din varukorg är tom.
        </p>

        <div id="cart-items"></div>

        <div class="cart-summary">
            <h3>Totalt: <span id="cart-total">0 kr</span></h3>

            <a href="products.php" class="continue-shopping">
                Fortsätt handla
            </a>

            <button type="button" class="checkout-button">
                Gå till kassan
            </button>
        </div>

    </section>

</main>

<footer>
    <p>© 2026 HGY Market</p>
</footer>

</body>
</html>
