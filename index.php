<!DOCTYPE html>
<html lang="sv">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>HGY Market</title>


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
           <a href="sales.php">Rea</a>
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



   <main class="sales">

       <section class="hero">

    <h2>Välkommen till HGY Market</h2>

    <p>
        Här hittar du HGY:s officiella merch.
    </p>

    <a href="products.php">
        <button>Se produkter</button>
    </a>

    <!-- RÖD MEDLEMSBUBBLA -->
    <div class="member-bubble">
    <h2>Endast för medlemmar!</h2>
    <p>Upptäck våra exklusiva erbjudanden på HGY Merch.</p>
    <p>Bli medlem hos HGY Market och få tillgång till våra speciella medlemspriser!</p>
    <a href="register.php" class="member-button">Bli medlem</a>
    <p class="member-login">Redan medlem? <a href="login.php">Logga in här</a></p>
</div>

</section>



       <section class="welcome">
           <h2>HGY:s officiella merch</h2>


           <p>
               Upptäck våra hoodies, t-shirts och andra produkter.
           </p>


           <h3>Högkvalitativa produkter</h3>
           <p>
               Vi erbjuder högkvalitativa produkter som representerar HGY:s varumärke och stil. 
               
           </p>
       </section>


   </main>


   <footer>
       <p>© 2026 HGY Market</p>
   </footer>


</body>
</html>
