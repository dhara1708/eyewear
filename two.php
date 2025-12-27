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
    die("❌ Connection failed: " . $conn->connect_error);
}
echo "✅ Database Connected!<br>";

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    echo "📩 Form Submitted!<br>";

    // Fetch form data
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

    echo "📌 Data Received:<br>";
    echo "Username: $username, Email: $email, Mobile: $mobile_no <br>";

    // Password Hashing
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Check if email or username already exists
    $check_user = "SELECT * FROM user1 WHERE email=? OR username=?";
    $stmt = $conn->prepare($check_user);
    $stmt->bind_param("ss", $email, $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo "❌ Error: Username or Email already exists!<br>";
    } else {
        // Insert data into database
        $sql = "INSERT INTO user1 (firstname, lastname, username, password, email, mobile_no, address, street_name, country, city, state_name, zipcode)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssssssss", $firstname, $lastname, $username, $hashed_password, $email, $mobile_no, $address, $street_name, $country, $city, $state_name, $zipcode);

        if ($stmt->execute()) {
            echo "✅ Registration successful!<br>";
        } else {
            echo "❌ SQL Insert Error: " . $stmt->error . "<br>";
        }
    }

    $stmt->close();
}

$conn->close();
?>
