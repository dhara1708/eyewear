<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "project");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$email = $_SESSION['email'];
$newpassword = $_POST['newpassword'];

$sql = "UPDATE final SET password = '$newpassword' WHERE email = '$email'";

if (mysqli_query($conn, $sql)) {
    echo "<script>alert('Password updated successfully'); window.location='log1.html';</script>";
} else {
    echo "Error updating password: " . mysqli_error($conn);
}
?>
