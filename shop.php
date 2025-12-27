<?php
// Include your database connection file
include 'db10.php';
session_start();

// Add to cart logic
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
    $productId = $_POST['product_id'];
    $_SESSION['cart'][] = $productId;
}

$result = mysqli_query($conn, "SELECT * FROM products");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop Gallery</title>
    <style>
        /* Global Styles */
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f5f5f5;
            padding: 40px 20px;
            margin: 0;
            color: #333;
        }

        h1 {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 40px;
            color: #222;
        }

        /* Product Grid */
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto;
        }

        /* Product Card */
        .product-card {
            position: relative;
            overflow: hidden;
            border-radius: 16px;
            background-color: white;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .product-card:hover {
            transform: scale(1.02);
        }

        .product-card img {
            width: 100%;
            height: 300px;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .product-card:hover img {
            transform: scale(1.05);
        }

        .info {
            padding: 15px;
            text-align: center;
        }

        .info .name {
            font-weight: bold;
            font-size: 1.1rem;
            margin-bottom: 8px;
        }

        .info .price {
            color: #4bb7d6;
            font-size: 1rem;
            font-weight: bold;
        }

        /* Hover Animation for Add to Cart Button */
        .add-to-cart {
            position: absolute;
            bottom: -100px;
            left: 0;
            right: 0;
            background-color: #111;
            color: white;
            padding: 16px;
            text-align: center;
            transition: bottom 0.5s ease;
        }

        .product-card:hover .add-to-cart {
            bottom: 0;
        }

        .add-to-cart form {
            margin: 0;
        }

        .add-to-cart button {
            background: none;
            border: none;
            color: white;
            font-size: 1rem;
            cursor: pointer;
            letter-spacing: 1px;
            transition: color 0.3s ease;
        }

        .add-to-cart button:hover {
            color: #5fbcd3;
        }

        @media screen and (max-width: 600px) {
            .product-card img {
                height: 240px;
            }
        }

        /* Optional: For smooth page transition */
        .transition {
            transition: opacity 0.3s ease-in-out;
        }
    </style>
</head>
<body>

<h1>Welcome to the Shop</h1>

<div class="product-grid">
    <?php while ($row = mysqli_fetch_assoc($result)) : ?>
        <div class="product-card transition">
            <img src="<?= $row['image'] ?>" alt="<?= htmlspecialchars($row['name']) ?>">
            <div class="info">
                <div class="name"><?= htmlspecialchars($row['name']) ?></div>
                <div class="price">$<?= number_format($row['price'], 2) ?></div>
            </div>
            <div class="add-to-cart">
                <button 
                    class="add-to-cart-btn" 
                    data-name="<?= htmlspecialchars($row['name']) ?>" 
                    data-price="<?= $row['price'] ?>" 
                    data-img="<?= $row['image'] ?>">
                    ADD TO CART 🛒
                </button>
            </div>
        </div>
    <?php endwhile; ?>
</div>


<!-- JavaScript for Dynamic Cart Handling -->
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const cartButtons = document.querySelectorAll('.add-to-cart-btn');

    cartButtons.forEach(button => {
      button.addEventListener('click', function (e) {
        e.preventDefault(); // prevent form-like behavior

        const name = this.getAttribute('data-name');
        const price = parseFloat(this.getAttribute('data-price'));
        const img = this.getAttribute('data-img');

        let cart = JSON.parse(localStorage.getItem('add-to-cart')) || [];

        const existingItem = cart.find(item => item.name === name);
        if (existingItem) {
          existingItem.qty += 1;
        } else {
          cart.push({ name, price, img, qty: 1 });
        }

        localStorage.setItem('add-to-cart', JSON.stringify(cart));

        // Optional: alert or redirect
        alert(name + " added to cart!");
        // window.location.href = "cart.html"; // uncomment if you want redirect
      });
    });
  });
</script>

</body>
</html>
