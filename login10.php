<?php
session_start();
$conn = new mysqli("localhost", "root", "", "project");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$email = $_POST['email'];
$password = $_POST['password'];

$stmt = $conn->prepare("SELECT * FROM final WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $row = $result->fetch_assoc();

    // 🔐 Verify password
    if (password_verify($password, $row['password'])) {

        $_SESSION['user'] = [
            'username' => $row['username'],
            'email' => $row['email'],
            'address' => $row['address'],
            'phone' => $row['phone'] ?? '',
        ];

        header("Location: index.html");  // ✅ Redirect
        exit();
    } else {
        echo "<script>alert('Invalid Email or Password'); window.location.href='log1.html';</script>";
    }
} else {
    echo "<script>alert('Invalid Email or Password'); window.location.href='log1.html';</script>";
}
$conn->close();
?>
