<?php
include "database.php";
session_start(); // Session start for login

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $password = $_POST["password"];

    // Check email in database
    $sql = "SELECT * FROM admin WHERE email = '$email'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        // Verify password
        if (password_verify($password, $row["password"])) {
            $_SESSION["admin_id"] = $row["admin_id"];
            $_SESSION["admin_name"] = $row["admin_name"];
            echo "Login Successful!";
            header("Location: dashboard.php"); // Redirect to dashboard
            exit();
        } else {
            echo "Invalid password!";
        }
    } else {
        echo "Invalid email!";
    }
}
?>






<?php
session_start();
include "connect.php"; // connect to database

$username = $_POST['username'];
$password = $_POST['password'];

$query = "SELECT * FROM final WHERE username='$username' AND password='$password'";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);

if ($user) {
    $_SESSION['username'] = $user['username'];
    echo json_encode(['success' => true, 'username' => $user['username']]);
} else {
    echo json_encode(['success' => false]);
}
?>

