
document.addEventListener("DOMContentLoaded", function () {
    const gallery = document.getElementById("gallery");
    const categoryTitle = document.getElementById("category-title");
    const imageModal = document.getElementById("imageModal");
    const modalImg = document.getElementById("modalImg");
    const closeModal = document.querySelector(".close");

    const urlParams = new URLSearchParams(window.location.search);
    const category = urlParams.get("category") || "Power-sunglasses";

    const categoryProducts = {
        "Power-sunglasses": [
            { img: "images/ps1.jpeg", name: "product1", price: "$9.00", reviews: "⭐⭐⭐⭐⭐ 26 Reviews", colors: ["#c69c83", "#d46b50"] },
            { img: "images/ps1.webp", name: "product2", price: "$9.00", reviews: "⭐⭐⭐⭐⭐ 23 Reviews", colors: ["#a77d62", "#b25c47"] },
            { img: "images/ps3.jpeg", name: "product3", price: "$10.00", reviews: "⭐⭐⭐⭐⭐ 30 Reviews", colors: ["#d4a38e", "#e17c64"] },
            { img: "images/ps4.webp", name: "product4", price: "$10.00", reviews: "⭐⭐⭐⭐⭐ 1136 Reviews", colors: ["#e4c4af", "#e98b72"] }
        ]
    };

    if (categoryProducts[category]) {
        categoryTitle.innerText = category.replace("-", " ").toUpperCase();

        categoryProducts[category].forEach(product => {
            const productDiv = document.createElement("div");
            productDiv.className = "product";

            const img = document.createElement("img");
            img.src = product.img;
            img.alt = product.name;
            img.className = "product-image";
            img.addEventListener("click", function () {
                modalImg.src = product.img;
                imageModal.style.display = "block";
            });
            img.onerror = function () {
                this.style.display = "none";
            };

            const productInfo = document.createElement("div");
            productInfo.className = "product-info";

            const name = document.createElement("h2");
            name.innerText = product.name;

            const price = document.createElement("p");
            price.innerText = product.price;
            price.className = "price";

            const reviews = document.createElement("p");
            reviews.innerText = product.reviews;
            reviews.className = "reviews";

            const colorContainer = document.createElement("div");
            colorContainer.className = "color-swatches";

            product.colors.forEach(color => {
                const colorDot = document.createElement("span");
                colorDot.className = "swatch";
                colorDot.style.backgroundColor = color;
                colorContainer.appendChild(colorDot);
            });

            const addToCartBtn = document.createElement("button");
            addToCartBtn.innerText = "ADD TO CART";
            addToCartBtn.className = "add-to-cart";
            addToCartBtn.addEventListener("click", function () {
                const priceValue = parseFloat(product.price.replace("$", ""));
                addToCart({
                    name: product.name,
                    price: priceValue,
                    img: product.img
                });
            });

            productInfo.appendChild(name);
            productInfo.appendChild(price);
            productInfo.appendChild(reviews);
            productInfo.appendChild(colorContainer);
            productInfo.appendChild(addToCartBtn);

            productDiv.appendChild(img);
            productDiv.appendChild(productInfo);
            gallery.appendChild(productDiv);
        });
    } else {
        gallery.innerHTML = "<p>No products available for this category.</p>";
    }

    // Modal close handlers
    closeModal.addEventListener("click", function () {
        imageModal.style.display = "none";
    });

    window.addEventListener("click", function (event) {
        if (event.target === imageModal) {
            imageModal.style.display = "none";
        }
    });

    // Add to Cart using localStorage
    function addToCart(product) {
        let cart = JSON.parse(localStorage.getItem('add-to-cart')) || [];

        const index = cart.findIndex(item => item.name === product.name);

        if (index !== -1) {
            cart[index].qty = (cart[index].qty || 1) + 1;
        } else {
            cart.push({ ...product, qty: 1 });
        }

        localStorage.setItem('add-to-cart', JSON.stringify(cart));
        alert(`${product.name} added to cart!`);
    }
});

