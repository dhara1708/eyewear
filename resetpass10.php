<?php
session_start();

// Connect to database
$conn = new mysqli("localhost", "root", "", "project");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// POST request handler
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $newpass = $_POST['newpass'];
    $confirmpass = $_POST['confirmpass'];
    
    if ($newpass !== $confirmpass) {
        echo "<script>alert('Passwords do not match!'); window.location.href='resetpass10.php';</script>";
        exit;
    }
    
    if (!isset($_SESSION['email'])) {
        echo "<script>alert('Session expired. Please try again.'); window.location.href='forgetpass10.php';</script>";
        exit;
    }
    
    $email = $_SESSION['email'];
    $hashed_password = password_hash($newpass, PASSWORD_DEFAULT); // ✅ Use hashed password
    
    $stmt = $conn->prepare("UPDATE final SET password = ? WHERE email = ?");
    $stmt->bind_param("ss", $hashed_password, $email);
    
    if ($stmt->execute()) {
        // ✅ Clean up session
        unset($_SESSION['otp'], $_SESSION['email']);
    
        echo "<script>alert('Password reset successful!'); window.location.href='log1.html';</script>";
    } else {
        echo "<script>alert('Error updating password');</script>";
    }
}

?>


<!DOCTYPE html>
<html>
<head>
    <title>Reset Password</title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(to right, #83a4d4, #b6fbff);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .container {
            background: #ffffff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0px 8px 20px rgba(0, 0, 0, 0.2);
            width: 350px;
            animation: fadeIn 1s ease-in-out;
        }
        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #333;
        }
        input[type="password"], input[type="submit"] {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 8px;
            transition: all 0.3s ease;
            font-size: 16px;
        }
        input[type="password"]:focus {
            border-color: #007BFF;
            outline: none;
            box-shadow: 0 0 8px rgba(0, 123, 255, 0.3);
        }
        input[type="submit"] {
            background-color: #007BFF;
            color: white;
            border: none;
            font-weight: bold;
        }
        input[type="submit"]:hover {
            background-color: #0056b3;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Reset Your Password</h2>
        <form method="POST">
            <input type="password" name="newpass" placeholder="New Password" required>
            <input type="password" name="confirmpass" placeholder="Confirm Password" required>
            <input type="submit" value="Reset Password">
        </form>
    </div>
</body>
</html>
