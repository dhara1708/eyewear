<?php
session_start();
require 'vendor/autoload.php'; // For PHPMailer

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Step 1: Connect to the database
$conn = mysqli_connect("localhost", "root", "", "project");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Step 2: Process the POST request
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $_SESSION['email'] = $email;

    // Step 3: Check if the email exists in the 'final' table
    $query = "SELECT * FROM final WHERE email = '$email'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        // Step 4: Generate and store OTP and time in session
        $otp = rand(100000, 999999);
        $_SESSION['otp'] = $otp;
        $_SESSION['otp_time'] = time(); // Store time for 5-min expiration

        // Step 5: Send OTP using PHPMailer
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'dharazinzuvadiya2@gmail.com';
            $mail->Password   = 'zclzxkbshjhehpvr'; // Gmail App Password
            $mail->SMTPSecure = 'tls';
            $mail->Port       = 587;

            $mail->setFrom('dharazinzuvadiya2@gmail.com', 'OTP System');
            $mail->addAddress($email);
            $mail->isHTML(true);
            $mail->Subject = 'Your OTP Code';
            $mail->Body    = "Your OTP is: <b>$otp</b><br>This code will expire in 5 minutes.";

            $mail->send();

            echo "<script>
                alert('OTP sent successfully!');
                window.location.href = 'verifyotp10.php';
            </script>";
        } catch (Exception $e) {
            echo "<script>alert('Mail sending failed: {$mail->ErrorInfo}');</script>";
        }
    } else {
        // Step 6: If email not found in table
        echo "<script>
            alert('Email not found. Please enter a registered email.');
            window.location.href = 'forgetpass10.php';
        </script>";
    }
}
?>
