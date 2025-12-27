<?php
// Database connection
$servername = "localhost";
$username = "root"; // Default XAMPP username
$password = ""; // Default XAMPP password
$dbname = "project";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data & sanitize inputs
  // $first_name = $conn->real_escape_string($_POST['first_name']);
    //$last_name = $conn->real_escape_string($_POST['last_name']);
    //$username = $conn->real_escape_string($_POST['username']);
   // $password = password_hash($_POST['password'], PASSWORD_BCRYPT); // Encrypt password
   // $email = $conn->real_escape_string($_POST['email']);
   // $phone = $conn->real_escape_string($_POST['mobile_no']);
   // $address = $conn->real_escape_string($_POST['address']);
   // $street = $conn->real_escape_string($_POST['street_name']);
    //$country = $conn->real_escape_string($_POST['country']);
    //$city = $conn->real_escape_string($_POST['city']);
    //$state = $conn->real_escape_string($_POST['state_name']);
    //$zip = $conn->real_escape_string($_POST['zipcode']);



$firstname = isset($_POST['firstname']) ? $_POST['firstname'] : '';
$lastname = isset($_POST['lastname']) ? $_POST['lastname'] : '';
$username = isset($_POST['username']) ? $_POST['username'] : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';
$email = isset($_POST['email']) ? $_POST['email'] : '';
$mobile_no = isset($_POST['mobile_no']) ? $_POST['mobile_no'] : '';
$address = isset($_POST['address']) ? $_POST['address'] : '';
$street_name = isset($_POST['street_name']) ? $_POST['street_name'] : '';
$country = isset($_POST['country']) ? $_POST['country'] : '';
$city = isset($_POST['city']) ? $_POST['city'] : '';
$state_name = isset($_POST['state_name']) ? $_POST['state_name'] : '';
$zipcode = isset($_POST['zipcode']) ? $_POST['zipcode'] : '';


    // Check if email or username already exists
    $check_user = "SELECT * FROM user1 WHERE email='$email' OR username='$username'";
    $result = $conn->query($check_user);

    if ($result->num_rows > 0) {
        echo "Error: Username or Email already exists!";
    } else {
        // Insert data into database
        $sql = "INSERT INTO user1 (firstname, lastname, username, password, email, mobile_no, address, street_name, country, city, state_name, zipcode)
        VALUES ('$firstname', '$lastname', '$username', '$password', '$email', '$mobile_no', '$address', '$street_name', '$country', '$city', '$state_name', '$zipcode')";
        

        if ($conn->query($sql) === TRUE) {
            echo "Registration successful!";
        } else {
            echo "Error: " . $conn->error;
        }
    }
}

// Close connection
$conn->close();
?>
