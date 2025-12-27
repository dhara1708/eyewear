<?php
//Admin Signup (register.php)

//Email unique hoga

//Password hash hoke store hoga

//Signup hone ke baad login page pe redirect hoga

//Admin Login (login.php)

//Email & password check karega

//Agar sahi hai toh dashboard (dashboard.php) pe redirect karega

//Admin Dashboard (dashboard.php)

//Sirf login hone ke baad accessible hoga

//Admin Logout (logout.php)

//Session destroy karke login page pe bhej dega


// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Debug Start
echo "Script Started...<br>";

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "project";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
echo "Database Connected!<br>";

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    echo "Form Submitted!<br>";

    // Get form data with validation
    $firstname   = isset($_POST['firstname']) ? trim($_POST['firstname']) : '';
    $lastname    = isset($_POST['lastname']) ? trim($_POST['lastname']) : '';
    $username    = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password    = isset($_POST['password']) ? trim($_POST['password']) : '';
    $email       = isset($_POST['email']) ? trim($_POST['email']) : '';
    $mobile_no   = isset($_POST['mobile_no']) ? trim($_POST['mobile_no']) : '';
    $address     = isset($_POST['address']) ? trim($_POST['address']) : '';
    $street_name = isset($_POST['street_name']) ? trim($_POST['street_name']) : '';
    $country     = isset($_POST['country']) ? trim($_POST['country']) : '';
    $city        = isset($_POST['city']) ? trim($_POST['city']) : '';
    $state_name  = isset($_POST['state_name']) ? trim($_POST['state_name']) : '';
    $zipcode     = isset($_POST['zipcode']) ? trim($_POST['zipcode']) : '';

    // Debug form values
    echo "Firstname: " . $firstname . "<br>";
    echo "Lastname: " . $lastname . "<br>";
    echo "Mobile No: " . $mobile_no . "<br>";
    echo "Street Name: " . $street_name . "<br>";
    echo "City: " . $city . "<br>";
    echo "State Name: " . $state_name . "<br>";
    echo "Zipcode: " . $zipcode . "<br>";

    // Check if email or username already exists
    $check_user = "SELECT * FROM user1 WHERE email=? OR username=?";
    $stmt = $conn->prepare($check_user);
    $stmt->bind_param("ss", $email, $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo "Error: Username or Email already exists!<br>";
    } else {
        // Secure password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Insert data into database
        $sql = $conn->prepare("INSERT INTO user1 (firstname, lastname, username, password, email, mobile_no, address, street_name, country, city, state_name, zipcode) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $sql->bind_param("ssssssssssss", $firstname, $lastname, $username, $hashed_password, $email, $mobile_no, $address, $street_name, $country, $city, $state_name, $zipcode);

        if ($sql->execute()) {
            echo "Registration successful!<br>";
        } else {
            echo "SQL Insert Error: " . $conn->error . "<br>";
        }
    }
}

$conn->close();
?>
