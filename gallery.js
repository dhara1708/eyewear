document.addEventListener("DOMContentLoaded", function () {
    const gallery = document.getElementById("gallery");
    const categoryTitle = document.getElementById("category-title");
  
    const detailModal = document.getElementById("detailModal");
    const detailImage = document.getElementById("detailImage");
    const detailName = document.getElementById("detailName");
    const detailPrice = document.getElementById("detailPrice");
    const detailDesc = document.getElementById("detailDesc");
    const detailReview = document.getElementById("detailReview");
    const detailAddToCart = document.getElementById("detailAddToCart");
  
    const urlParams = new URLSearchParams(window.location.search);
    const category = urlParams.get("category");
  
    const categoryProducts = {
      sunglasses: [
        {
          img: "images/product7.jpg",
          name: "Rose Horizon",
          price: "$9.00",
          reviews: "⭐⭐⭐⭐⭐ 26 Reviews",
          colors: ["#c69c83", "#d46b50"],
          description: `Size: Medium (Lens: 52mm, Bridge: 18mm, Temple: 140mm)
  Material: TR90 Flexible Plastic
  Frame Type: Full Rim
  Lens: Gradient Rose UV400
  Ideal for oval and square face shapes
  Style: Casual & City Wear
  Unisex design with modern curves and matte finish.
  Available in Rose Gold, Champagne Bronze.`
        },
        {
          img: "images/product8.jpg",
          name: "Neon Blaze",
          price: "$9.00",
          reviews: "⭐⭐⭐⭐⭐ 23 Reviews",
          colors: ["#a77d62", "#b25c47"],
          description: "Bold, eye-catching yellow lenses in a lightweight frame, perfect for urban fashion and streetwear."
        },
        {
          img: "images/product3.jpg",
          name: "Ocean Drift",
          price: "$10.00",
          reviews: "⭐⭐⭐⭐⭐ 30 Reviews",
          colors: ["#d4a38e", "#e17c64"],
          description: "Beach-ready wayfarer sunglasses with blue reflective UV400 lenses for ultimate sun protection."
        },
        {
          img: "images/product4.jpg",
          name: "Shadow Flux",
          price: "$10.00",
          reviews: "⭐⭐⭐⭐⭐ 1136 Reviews",
          colors: ["#e4c4af", "#e98b72"],
          description: "Oversized polycarbonate sunglasses with deep violet anti-scratch lenses, making a bold fashion statement."
        }
      ]
    };
  
    if (category && categoryProducts[category]) {
      categoryTitle.innerText = category.replace("-", " ").toUpperCase();
  
      categoryProducts[category].forEach(product => {
        const productDiv = document.createElement("div");
        productDiv.className = "product";
  
        const img = document.createElement("img");
        img.src = product.img;
        img.alt = product.name;
        img.className = "product-image";
        img.addEventListener("click", () => openDetailModal(product));
  
        const productInfo = document.createElement("div");
        productInfo.className = "product-info";
  
        const name = document.createElement("h2");
        name.innerText = product.name;
  
        const price = document.createElement("p");
        price.innerText = product.price;
        price.className = "price";
  
        const colorContainer = document.createElement("div");
        colorContainer.className = "color-swatches";
        product.colors.forEach(color => {
          const dot = document.createElement("span");
          dot.className = "swatch";
          dot.style.backgroundColor = color;
          colorContainer.appendChild(dot);
        });
  
        const addToCartBtn = document.createElement("button");
        addToCartBtn.innerText = "ADD TO CART";
        addToCartBtn.className = "add-to-cart";
        addToCartBtn.addEventListener("click", () => {
          const priceVal = parseFloat(product.price.replace("$", ""));
          addToCart({ name: product.name, price: priceVal, img: product.img });
        });
  
        productInfo.appendChild(name);
        productInfo.appendChild(price);
        productInfo.appendChild(colorContainer);
        productInfo.appendChild(addToCartBtn);
  
        productDiv.appendChild(img);
        productDiv.appendChild(productInfo);
        gallery.appendChild(productDiv);
      });
    } else {
      gallery.innerHTML = "<p>No products available for this category.</p>";
    }
  
    function openDetailModal(product) {
      detailImage.src = product.img;
      detailName.innerText = product.name;
      detailPrice.innerText = product.price;
      detailDesc.innerText = product.description;
      detailReview.innerText = product.reviews;
  
      detailDesc.style.opacity = 0;
      detailDesc.style.transition = "opacity 0.6s ease-in-out";
      setTimeout(() => {
        detailDesc.style.opacity = 1;
      }, 100);
  
      detailModal.style.display = "block";
  
      detailAddToCart.onclick = function () {
        addToCart({
          name: product.name,
          price: parseFloat(product.price.replace("$", "")),
          img: product.img
        });
        closeDetailModal();
      };
    }
  
    function closeDetailModal() {
      detailModal.style.display = "none";
    }
  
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
  
    // Close modal on outside click
    window.addEventListener("click", function (e) {
      if (e.target === detailModal) closeDetailModal();
    });
  
    // Handle broken images
    document.querySelectorAll(".product-image").forEach(img => {
      img.onerror = function () {
        this.style.display = "none";
      };
    });
  });
  