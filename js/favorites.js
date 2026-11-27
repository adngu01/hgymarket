// HÄMTA SPARADE FAVORITER
function getFavorites() {
return JSON.parse(localStorage.getItem("favorites")) || [];
}

// SPARA FAVORITER
function saveFavorites(favorites) {
localStorage.setItem("favorites", JSON.stringify(favorites));
}

// HANTERA HJÄRTAN PÅ PRODUKTSIDAN
document.querySelectorAll(".product").forEach(product => {

const button = product.querySelector(".favorite-button");

// Hoppa över produkter som saknar favoritknapp
if (!button) return;

const name = product.dataset.name;

// Kontrollera om produkten redan är gillad
let favorites = getFavorites();

if (favorites.some(item => item.name === name)) {
    button.classList.add("active");
    button.textContent = "♥";
    button.setAttribute("aria-pressed", "true");
} else {
    button.textContent = "♡";
    button.setAttribute("aria-pressed", "false");
}

// NÄR MAN KLICKAR PÅ HJÄRTAT
button.addEventListener("click", () => {

    let favorites = getFavorites();

    const exists = favorites.some(item => item.name === name);

    if (exists) {

        // TA BORT FRÅN FAVORITER
        favorites = favorites.filter(item => item.name !== name);

        button.classList.remove("active");
        button.textContent = "♡";
        button.setAttribute("aria-pressed", "false");

    } else {

        // LÄGG TILL I FAVORITER
        favorites.push({
            name: product.dataset.name,
            price: product.dataset.price,
            image: product.dataset.image
        });

        button.classList.add("active");
        button.textContent = "♥";
        button.setAttribute("aria-pressed", "true");
    }

    // SPARA ÄNDRINGARNA
    saveFavorites(favorites);

});

});

// VISA FAVORITER PÅ FAVORITSIDAN
const favoritesList = document.getElementById("favorites-list");

if (favoritesList) {

const favorites = getFavorites();

if (favorites.length === 0) {

    favoritesList.innerHTML = "<p>Du har inga gillade varor än.</p>";

} else {

    favorites.forEach(product => {

        const article = document.createElement("article");
        article.className = "product";

        // PRODUKTBILD
        const image = document.createElement("img");
        image.className = "product-image";
        image.src = product.image;
        image.alt = product.name;

        // PRODUKTNAMN
        const title = document.createElement("h2");
        title.textContent = product.name;

        // PRODUKTPRIS
        const price = document.createElement("p");
        price.className = "product-price";
        price.textContent = product.price;

        // TA BORT FAVORIT
        const removeButton = document.createElement("button");
        removeButton.className = "favorite-button active";
        removeButton.type = "button";
        removeButton.textContent = "♥";
        removeButton.setAttribute("aria-label", "Ta bort från gillade varor");
        removeButton.setAttribute("aria-pressed", "true");

        removeButton.addEventListener("click", () => {

            let updatedFavorites = getFavorites();

            updatedFavorites = updatedFavorites.filter(
                item => item.name !== product.name
            );

            saveFavorites(updatedFavorites);

            article.remove();

            if (updatedFavorites.length === 0) {
                favoritesList.innerHTML =
                    "<p>Du har inga gillade varor än.</p>";
            }

        });

        // LÄGG TILL ALLT I PRODUKTKORTET
        article.appendChild(removeButton);
        article.appendChild(image);
        article.appendChild(title);
        article.appendChild(price);

        favoritesList.appendChild(article);

    });

}

}