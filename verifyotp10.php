<?php
session_start();

require 'vendor/autoload.php'; // PHPMailer autoloader must be at top
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$max_attempts = 3;
$block_duration = 120; // in seconds
$otp_expiry_duration = 300; // 5 minutes

// Initialize session vars
if (!isset($_SESSION['otp_attempts'])) $_SESSION['otp_attempts'] = 0;
if (!isset($_SESSION['otp_block_time'])) $_SESSION['otp_block_time'] = null;

// If user is blocked
if ($_SESSION['otp_block_time']) {
    $time_passed = time() - $_SESSION['otp_block_time'];
    if ($time_passed < $block_duration) {
        $remaining = $block_duration - $time_passed;
        echo "<script>
            alert('Too many wrong attempts. Please wait $remaining seconds.');
            window.location.href='verifyotp10.php';
        </script>";
        exit;
    } else {
        $_SESSION['otp_attempts'] = 0;
        $_SESSION['otp_block_time'] = null;
    }
}

// VERIFY OTP
if (isset($_POST['verify'])) {
    $entered_otp = trim($_POST['otp']);
    $session_otp = $_SESSION['otp'] ?? null;

    // Expiry check
    if (!$session_otp || !isset($_SESSION['otp_time']) || (time() - $_SESSION['otp_time']) > $otp_expiry_duration) {
        echo "<script>alert('OTP has expired. Please request a new one.'); window.location.href='sendotp10.php';</script>";
        exit;
    }

    // Match
    if ($entered_otp == $session_otp) {
        unset($_SESSION['otp'], $_SESSION['otp_time']);
        $_SESSION['otp_attempts'] = 0;
        $_SESSION['otp_block_time'] = null;

        echo "<script>alert('OTP Verified Successfully'); window.location.href='resetpass10.php';</script>";
        exit;
    } else {
        $_SESSION['otp_attempts']++;
        if ($_SESSION['otp_attempts'] >= $max_attempts) {
            $_SESSION['otp_block_time'] = time();
            echo "<script>
                alert('Too many wrong attempts. Blocked for 2 minutes.');
                window.location.href='verifyotp10.php';
            </script>";
            exit;
        } else {
            $left = $max_attempts - $_SESSION['otp_attempts'];
            echo "<script>
                alert('Invalid OTP. You have $left attempt(s) left.');
                window.location.href='verifyotp10.php';
            </script>";
            exit;
        }
    }
}

// RESEND OTP
if (isset($_POST['resend'])) {
    if (!isset($_SESSION['email'])) {
        echo "<script>alert('Session expired. Please start over.'); window.location.href='forgetpass10.php';</script>";
        exit;
    }
    
    $otp = rand(100000, 999999);
    $_SESSION['otp'] = $otp;
    $_SESSION['otp_time'] = time();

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
        $mail->addAddress($_SESSION['email']);
        $mail->isHTML(true);
        $mail->Subject = 'Resent OTP';
        $mail->Body    = "Your new OTP is: <b>$otp</b><br>This code will expire in 5 minutes.";

        $mail->send();
        echo "<script>alert('New OTP sent successfully.'); window.location.href='verifyotp10.php';</script>";
    } catch (Exception $e) {
        echo "<script>alert('Failed to resend OTP: {$mail->ErrorInfo}');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Verify OTP</title>
    <style>
        body {
            font-family: Arial;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .container {
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        }
        input {
            padding: 10px;
            width: 100%;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 8px;
        }
        input[type="submit"] {
            background-color: #007BFF;
            color: white;
            border: none;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: #0056b3;
        }
        .resend {
            background-color: gray;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Enter OTP</h2>
        <form method="POST">
            <input type="number" name="otp" placeholder="Enter OTP" required>
            <input type="submit" name="verify" value="Verify OTP">
        </form>
        <form method="POST">
            <input type="submit" name="resend" value="Resend OTP" class="resend">
        </form>
    </div>
</body>
</html>
