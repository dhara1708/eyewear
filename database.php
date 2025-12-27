<?php
$servername = "localhost";
$username = "root"; // XAMPP ka default username
$password = ""; // Default password blank hota hai
$dbname = "project"; // Yaha apne database ka naam likhein

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
