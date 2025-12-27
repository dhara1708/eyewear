<?php
include 'db10.php';

// Handle deletion
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);

    // First, get the image path to delete the file
    $getImageQuery = mysqli_query($conn, "SELECT image FROM products WHERE id = $delete_id");
    if ($row = mysqli_fetch_assoc($getImageQuery)) {
        $imagePath = $row['image'];
        if (file_exists($imagePath)) {
            unlink($imagePath); // Delete the image file
        }
    }

    // Delete the product from database
    mysqli_query($conn, "DELETE FROM products WHERE id = $delete_id");

    // Redirect to avoid URL issue after refresh
    header("Location: admin_upload.php");
    exit();
}
?>


<?php
include 'db10.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['product_image'])) {
    $product_name = $_POST['product_name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $target_dir = "glasses/";
    $target_file = $target_dir . basename($_FILES["product_image"]["name"]);
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    if (getimagesize($_FILES["product_image"]["tmp_name"]) !== false) {
        if (move_uploaded_file($_FILES["product_image"]["tmp_name"], $target_file)) {
            $sql = "INSERT INTO products (name, description, price, image) 
                    VALUES ('$product_name', '$description', '$price', '$target_file')";
            if (mysqli_query($conn, $sql)) {
                echo "<div class='success-message'>Product uploaded successfully!</div>";
            } else {
                echo "<div class='error-message'>Error: " . mysqli_error($conn) . "</div>";
            }
        } else {
            echo "<div class='error-message'>Error uploading file.</div>";
        }
    } else {
        echo "<div class='error-message'>File is not an image.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Product Upload</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      padding: 0;
      background: #eef2f7;
    }

    .container {
      max-width: 600px;
      margin: 2rem auto;
      padding: 2rem;
      background: white;
      border-radius: 16px;
      box-shadow: 0 8px 24px rgba(0,0,0,0.1);
      animation: fadeIn 0.8s ease-out;
    }

    h1 {
      text-align: center;
      margin-bottom: 1.5rem;
      color: #2d3436;
    }

    label {
      font-weight: 600;
      margin-bottom: 6px;
      display: block;
    }

    input[type="text"],
    input[type="number"],
    textarea,
    input[type="file"] {
      width: 100%;
      padding: 12px;
      margin-bottom: 1rem;
      border-radius: 8px;
      border: 1px solid #dfe6e9;
      font-size: 1rem;
    }

    input[type="submit"] {
      width: 100%;
      padding: 12px;
      background: #0984e3;
      color: white;
      border: none;
      border-radius: 8px;
      font-size: 1.1rem;
      font-weight: bold;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    input[type="submit"]:hover {
      background: #0652dd;
    }

    .success-message, .error-message {
      text-align: center;
      padding: 12px;
      border-radius: 6px;
      margin: 1rem auto;
      max-width: 500px;
      font-weight: bold;
      animation: fadeIn 0.6s ease;
    }

    .success-message {
      background-color: #00b894;
      color: white;
    }

    .error-message {
      background-color: #d63031;
      color: white;
    }

    .product-list {
      max-width: 900px;
      margin: 2rem auto;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 1.5rem;
      padding: 0 1rem;
    }

    .product-item {
      background: white;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 6px 20px rgba(0,0,0,0.08);
      transition: transform 0.3s ease;
      display: flex;
      flex-direction: column;
    }

    .product-item:hover {
      transform: translateY(-5px);
    }

    .product-item img {
      width: 100%;
      height: 200px;
      object-fit: cover;
    }

    .product-info {
      padding: 1rem;
    }

    .product-info h3 {
      margin: 0 0 0.5rem 0;
      color: #2d3436;
    }

    .product-info .price {
      color: #0984e3;
      font-weight: bold;
      margin-bottom: 0.5rem;
    }

    .actions {
      display: flex;
      justify-content: space-between;
      gap: 0.5rem;
      padding: 0 1rem 1rem;
    }

    .actions a button {
      flex: 1;
      padding: 10px;
      background: #0984e3;
      border: none;
      color: white;
      border-radius: 8px;
      font-weight: 600;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    .actions a button:hover {
      background: #0652dd;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>

  <div class="container">
    <h1>Upload New Product</h1>
    <form action="admin_upload.php" method="POST" enctype="multipart/form-data">
      <label for="product_name">Product Name</label>
      <input type="text" name="product_name" id="product_name" required>

      <label for="description">Description</label>
      <textarea name="description" id="description" required></textarea>

      <label for="price">Price</label>
      <input type="number" name="price" id="price" required>

      <label for="product_image">Product Image</label>
      <input type="file" name="product_image" id="product_image" required>

      <input type="submit" value="Upload Product">
    </form>
    <a href="shop.php"><button style="margin-top: 1rem; width: 100%;">Go to Shop</button></a>
  </div>

  <div class="product-list">
    <?php
    include 'db10.php';
    $result = mysqli_query($conn, "SELECT * FROM products");
    while ($row = mysqli_fetch_assoc($result)) {
        echo '<div class="product-item">';
        echo '<img src="' . $row['image'] . '" alt="Product">';
        echo '<div class="product-info">';
        echo '<h3>' . htmlspecialchars($row['name']) . '</h3>';
        echo '<div class="price">$' . number_format($row['price'], 2) . '</div>';
        echo '<p>' . htmlspecialchars($row['description']) . '</p>';
        echo '</div>';
        echo '<div class="actions">';
        echo '<a href="edit_product.php?id=' . $row['id'] . '"><button>Edit</button></a>';
        echo '<a href="?delete_id=' . $row['id'] . '"><button>Delete</button></a>';
        echo '</div>';
        echo '</div>';
    }
    mysqli_close($conn);
    ?>
  </div>

</body>
</html>
