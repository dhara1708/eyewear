
<?php
//login successfully ho jay to ye page open hoga
session_start();
if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php"); // Redirect to login if not logged in
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
</head>
<body>
    <h1>Welcome, <?php echo $_SESSION["admin_name"]; ?>!</h1>
    <a href="logout.php">Logout</a>
</body>
</html>
