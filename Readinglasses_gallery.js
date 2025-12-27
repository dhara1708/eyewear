document.addEventListener("DOMContentLoaded", function () {
    const gallery = document.getElementById("gallery");
    const categoryTitle = document.getElementById("category-title");
    const imageModal = document.getElementById("imageModal");
    const modalImg = document.getElementById("modalImg");
    const closeModal = document.querySelector(".close");

    const urlParams = new URLSearchParams(window.location.search);
    const category = urlParams.get("category") || "ReadingGlasses";  // ✅ Make sure this matches your key

    // ✅ Correct category key
    const categoryProducts = {
        "ReadingGlasses": [
            {
                img: "images/r1.jpg",
                name: "product1",
                price: "$9.00",
                reviews: "⭐⭐⭐⭐⭐ 26 Reviews",
                colors: ["#c69c83", "#d46b50"]
            },
            {
                img: "images/r2.jpg",
                name: "product2",
                price: "$9.00",
                reviews: "⭐⭐⭐⭐⭐ 23 Reviews",
                colors: ["#a77d62", "#b25c47"]
            },
            {
                img: "images/r3.jpg",
                name: "product3",
                price: "$10.00",
                reviews: "⭐⭐⭐⭐⭐ 30 Reviews",
                colors: ["#d4a38e", "#e17c64"]
            }
        ]
    };

    if (category && categoryProducts[category]) {
        // ✅ Show Category Title
        if (categoryTitle) {
            categoryTitle.innerText = category.replace(/([A-Z])/g, " $1").trim().toUpperCase();
        }

        categoryProducts[category].forEach(product => {
            const productDiv = document.createElement("div");
            productDiv.className = "product";

            const img = document.createElement("img");
            img.src = product.img;
            img.alt = product.name;
            img.className = "product-image";

            // ✅ Modal image view
            img.addEventListener("click", function () {
                modalImg.src = product.img;
                imageModal.style.display = "block";
            });

            // ✅ If image fails to load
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

            // ✅ Add to cart click handler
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

    // ✅ Close modal logic
    closeModal.addEventListener("click", function () {
        imageModal.style.display = "none";
    });

    window.addEventListener("click", function (event) {
        if (event.target === imageModal) {
            imageModal.style.display = "none";
        }
    });

    // ✅ Add to Cart Function (works with localStorage)
    function addToCart(product) {
        let cart = JSON.parse(localStorage.getItem('add-to-cart')) || [];

        const index = cart.findIndex(item => item.name === product.name);

        if (index !== -1) {
            cart[index].qty += 1;
        } else {
            cart.push({ ...product, qty: 1 });
        }

        localStorage.setItem('add-to-cart', JSON.stringify(cart));
        alert(`${product.name} added to cart!`);
    }
});
