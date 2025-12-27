<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "project";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $firstname   = trim($_POST['first_name']);
    $lastname    = trim($_POST['last_name']);
    $username    = trim($_POST['username']);
    $password    = trim($_POST['password']);
    $email       = trim($_POST['email']);
    $mobile_no   = trim($_POST['phone']);
    $address     = trim($_POST['address']);
    $street_name = trim($_POST['street']);
    $country     = trim($_POST['country']);
    $city        = trim($_POST['city']);
    $state_name  = trim($_POST['state']);
    $zipcode     = trim($_POST['zip']);

    // Password Hashing
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // ✅ Ignore duplicate entries & insert new data
    $sql = "INSERT IGNORE INTO user1 (firstname, lastname, username, password, email, mobile_no, address, street_name, country, city, state_name, zipcode) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssssssss", $firstname, $lastname, $username, $hashed_password, $email, $mobile_no, $address, $street_name, $country, $city, $state_name, $zipcode);

    if ($stmt->execute()) {
        echo "✅ Registration successful!";
    } else {
        echo "❌ Error: " . $conn->error;
    }

    $stmt->close();
}

$conn->close();
?>
