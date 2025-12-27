document.addEventListener("DOMContentLoaded", function () {
    const gallery = document.getElementById("gallery");
    const imageModal = document.getElementById("imageModal");
    const modalImg = document.getElementById("modalImg");
    const closeModal = document.querySelector(".close");

    // Product list with colors added
    const lensesProducts = [
        {
            img: "images/e1.jpeg",
            name: "Soft Vision",
            price: "$15.00",
            reviews: "⭐⭐⭐⭐⭐ 5 Reviews",
            colors: ["#d9c9b8", "#eae0d5"]
        },
        {
            img: "images/e2.jpeg",
            name: "Clear Comfort",
            price: "$18.00",
            reviews: "⭐⭐⭐⭐ 4 Reviews",
            colors: ["#c0c0c0", "#b0aeb1"]
        },
        {
            img: "images/l1.jpg",
            name: "Ultra Comfort",
            price: "$20.00",
            reviews: "⭐⭐⭐⭐⭐ 67 Reviews",
            colors: ["#f0d9c1", "#d2b48c"]
        }
    ];

    // Setup test category
    const categoryProducts = {
        lenses: lensesProducts
    };
    const category = "lenses";
    const categoryTitle = document.getElementById("category-title");

    if (category && categoryProducts[category]) {
        if (categoryTitle) {
            categoryTitle.innerText = category.replace("-", " ").toUpperCase();
        }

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

            if (product.colors && Array.isArray(product.colors)) {
                product.colors.forEach(color => {
                    const colorDot = document.createElement("span");
                    colorDot.className = "swatch";
                    colorDot.style.backgroundColor = color;
                    colorContainer.appendChild(colorDot);
                });
            }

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

    closeModal.addEventListener("click", function () {
        imageModal.style.display = "none";
    });

    window.addEventListener("click", function (event) {
        if (event.target === imageModal) {
            imageModal.style.display = "none";
        }
    });

    // Add to Cart Function (localStorage)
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