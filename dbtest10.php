<?php
$conn = new mysqli("localhost", "root", "", "project");
if ($conn->connect_error) {
    die("❌ Database Connection Failed: " . $conn->connect_error);
} else {
    echo "✅ Database Connected!";
}
?>
