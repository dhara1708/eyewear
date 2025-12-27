<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection
$conn = new mysqli("localhost", "root", "", "project");

// Check connection
if ($conn->connect_error) {
    die(json_encode(["error" => "Database connection failed: " . $conn->connect_error]));
}

// Fetch inventory data (now including 'description' and 'image')
$sql = "SELECT id, name, description, price, image, quantity FROM products";
$result = $conn->query($sql);

// Prepare output
$inventory = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $inventory[] = $row;
    }
}

// Return JSON response
header('Content-Type: application/json');
echo json_encode($inventory);

// Close connection
$conn->close();
?>
