// HÄMTA VARUKORGEN
function getCart() {
    return JSON.parse(localStorage.getItem("cart")) || [];
}

// SPARA VARUKORGEN
function saveCart(cart) {
    localStorage.setItem("cart", JSON.stringify(cart));
}

// LÄGG TILL PRODUKT I VARUKORGEN
function addToCart(product) {
    let cart = getCart();

    const existingProduct = cart.find(item => item.name === product.name);

    if (existingProduct) {
        existingProduct.quantity++;
    } else {
        cart.push({
            ...product,
            quantity: 1
        });
    }

    saveCart(cart);

    alert(product.name + " har lagts till i varukorgen!");
}

// KLICKA PÅ KÖP NU
document.addEventListener("click", function(event) {

    const button = event.target.closest(".add-to-cart-button");

    if (!button) return;

    const product = button.closest(".product");

    if (!product) return;

    const name = product.dataset.name;
    const price = parseInt(product.dataset.price.replace(/\D/g, ""), 10);
    const image = product.dataset.image;

    addToCart({
        name: name,
        price: price,
        image: image
    });

});

// VISA PRODUKTERNA I VARUKORGEN
function displayCart() {

    const cartItems = document.getElementById("cart-items");
    const cartTotal = document.getElementById("cart-total");
    const emptyMessage = document.getElementById("cart-empty");

    if (!cartItems) return;

    const cart = getCart();

    cartItems.innerHTML = "";

    if (cart.length === 0) {
        emptyMessage.style.display = "block";
        cartTotal.textContent = "0 kr";
        return;
    }

    emptyMessage.style.display = "none";

    let total = 0;

    cart.forEach(item => {

        const itemTotal = item.price * item.quantity;
        total += itemTotal;

        const article = document.createElement("article");
        article.className = "cart-item";

        article.innerHTML = `
            <img src="${item.image}" alt="${item.name}">

            <div class="cart-item-info">
                <h3>${item.name}</h3>
                <p>${item.price} kr</p>

                <div class="quantity-controls">
                    <button type="button" class="decrease-quantity"
                        data-name="${item.name}">−</button>

                    <span>${item.quantity}</span>

                    <button type="button" class="increase-quantity"
                        data-name="${item.name}">+</button>
                </div>

                <button type="button" class="remove-cart-item"
                    data-name="${item.name}">
                    Ta bort
                </button>
            </div>

            <strong>${itemTotal} kr</strong>
        `;

        cartItems.appendChild(article);
    });

    cartTotal.textContent = total + " kr";
}

// ÄNDRA ANTAL ELLER TA BORT PRODUKTER
document.addEventListener("click", function(event) {

    const name = event.target.dataset.name;

    if (!name) return;

    let cart = getCart();

    if (event.target.classList.contains("increase-quantity")) {

        const item = cart.find(item => item.name === name);

        if (item) item.quantity++;

    }

    if (event.target.classList.contains("decrease-quantity")) {

        const item = cart.find(item => item.name === name);

        if (item) {
            item.quantity--;

            if (item.quantity <= 0) {
                cart = cart.filter(item => item.name !== name);
            }
        }
    }

    if (event.target.classList.contains("remove-cart-item")) {
        cart = cart.filter(item => item.name !== name);
    }

    saveCart(cart);
    displayCart();

});

// VISA VARUKORGEN NÄR SIDAN ÖPPNAS
document.addEventListener("DOMContentLoaded", displayCart);