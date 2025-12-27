<?php
session_start();
include("config10.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_SESSION['email'];
    $newpass = $_POST['newpass'];

    $update = mysqli_query($con, "UPDATE final SET password='$newpass' WHERE email='$email'");
    if ($update) {
        session_destroy();
        echo "<script>alert('Password updated successfully'); window.location.href='log1.html';</script>";
    } else {
        echo "Failed to update password.";
    }
}
?>
