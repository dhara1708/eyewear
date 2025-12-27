<?php
session_start();

// Check login
if (!isset($_SESSION['user']) || !isset($_SESSION['user']['email'])) {
    echo "Cart saved to server:  User not logged in!";
    exit();
}

// User session data
$email = $_SESSION['user']['email'];
$username = $_SESSION['user']['username'];
$address = $_SESSION['user']['address'];
$date = date("Y-m-d H:i:s");

// Database connection
$conn = new mysqli("localhost", "root", "", "project");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get cart items from JavaScript fetch
$cartData = json_decode(file_get_contents("php://input"), true);
if (!$cartData || !is_array($cartData)) {
    echo "Invalid cart data!";
    exit();
}

// Prepare statement
$stmt = $conn->prepare("INSERT INTO orders (username, email, address, product_name, price, quantity, image, order_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sssssdss", $username, $email, $address, $productName, $price, $quantity, $image, $date);

// Loop through cart items
$insertedItems = [];

foreach ($cartData as $item) {
    // Validate all required fields
    if (empty($item['name']) || !isset($item['price']) || empty($item['img'])) {
        continue; // skip incomplete items
    }

    $productName = trim($item['name']);
    $price = floatval($item['price']);
    $image = trim($item['img']);
    $quantity = isset($item['quantity']) ? intval($item['quantity']) : 1;

    // Skip items with 0 price or already processed in this loop
    if ($price <= 0 || in_array($productName . $image, $insertedItems)) {
        continue;
    }

    if (!$stmt->execute()) {
        echo "Error: " . $stmt->error;
        exit();
    }

    $insertedItems[] = $productName . $image; // Mark as inserted
}

$stmt->close();
$conn->close();

if (empty($insertedItems)) {
    echo "No valid items to save.";
} else {
    echo "Order placed successfully!";
}
?>
