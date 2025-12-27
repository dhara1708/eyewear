<?php
session_start();
if (isset($_SESSION['username'])) {
    $username = $_SESSION['username'];
    $conn = new mysqli("localhost", "root", "", "project");
    $stmt = $conn->prepare("SELECT address FROM final WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    echo json_encode([
        "success" => true,
        "username" => $username,
        "address" => $row["address"]
    ]);
} else {
    echo json_encode(["success" => false]);
}
?>
