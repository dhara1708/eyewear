<?php
session_start();

$response = ['loggedIn' => false];

if (isset($_SESSION['user']) && isset($_SESSION['user']['email'])) {
    $response['loggedIn'] = true;
    $response['username'] = $_SESSION['user']['username'];
}

echo json_encode($response);
?>
