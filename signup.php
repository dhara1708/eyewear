<?php
include "database.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $admin_name = $_POST["admin_name"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];
    $mobile_no = $_POST["mobile_no"];

    // Check if passwords match
    if ($password !== $confirm_password) {
        echo "Passwords do not match!";
        exit();
    }

    // Hash password for security
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Check if email already exists
    $check_email = "SELECT * FROM admin WHERE email = '$email'";
    $result = $conn->query($check_email);

    if ($result->num_rows > 0) {
        echo "Email already exists!";
    } else {
        // Insert into database
        $sql = "INSERT INTO admin (admin_name, email, password, mobile_no) 
                VALUES ('$admin_name', '$email', '$hashed_password', '$mobile_no')";
        
        if ($conn->query($sql) === TRUE) {
            echo "Signup Successful!";
            header("Location: login.php"); // Redirect to login page
            exit();
        } else {
            echo "Error: " . $conn->error;
        }
    }
}
?>
