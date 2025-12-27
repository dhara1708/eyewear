<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    die("Not logged in.");
}

$user_id = $_SESSION['user_id'];
$address = $_POST['address'];
$phone = $_POST['phone'];

$conn = new mysqli("localhost", "root", "", "project");

$sql = "UPDATE final SET address = ?, phone = ? WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssi", $address, $phone, $user_id);
$stmt->execute();
$stmt->close();

// You could also insert an order here or redirect to payment
echo "✔️ Address & phone updated! Proceeding with order...";
// Redirect to payment or confirmation page
// header("Location: payment.php");
?>
