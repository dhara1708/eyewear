<?php
$conn = new mysqli("localhost", "root", "", "project");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$first_name = $_POST['first_name'];
$last_name = $_POST['last_name'];
$username = $_POST['username'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
$email = $_POST['email'];
$phone = $_POST['phone'];
$address = $_POST['address'];
$street = $_POST['street'];
$country = $_POST['country'];
$city = $_POST['city'];
$state = $_POST['state'];
$zip = $_POST['zip'];

$sql = "INSERT INTO final (first_name, last_name, username, password, email, phone, address, street, country, city, state, zip)
        VALUES ('$first_name', '$last_name', '$username', '$password', '$email', '$phone', '$address', '$street', '$country', '$city', '$state', '$zip')";

if ($conn->query($sql) === TRUE) {
    echo "<script>alert('Registration Successful');window.location.href='log1.html';</script>";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}
$conn->close();
?>
