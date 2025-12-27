<?php
// Connect to DB
$conn = new mysqli("localhost", "root", "", "project");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Step 1: Update user_id in orders table
$updateSql = "UPDATE orders o
JOIN final u ON o.username = u.username
SET o.user_id = u.id";
$conn->query($updateSql); // Optional: check success if needed

// Step 2: Fetch orders with user info
$sql = "SELECT o.id AS order_id, o.username, o.email, o.address, o.product_name, o.quantity, o.price, o.order_date
        FROM orders o
        ORDER BY o.order_date DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>All Orders - Admin Panel</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: #f4f6f8;
      padding: 2rem;
    }
    h2 {
      margin-bottom: 1.5rem;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      background: white;
      box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }
    th, td {
      padding: 1rem;
      text-align: left;
      border-bottom: 1px solid #eee;
    }
    th {
      background: #0984e3;
      color: white;
    }
    tr:hover {
      background: #f1f1f1;
    }
  </style>
</head>
<body>

  <h2>All Orders</h2>
  <table>
    <thead>
      <tr>
        <th>Order ID</th>
        <th>User</th>
        <th>Email</th>
        <th>Address</th>
        <th>Product</th>
        <th>Qty</th>
        <th>Price</th>
        <th>Date</th>
      </tr>
    </thead>
    <tbody>
      <?php
      if ($result && $result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
          echo "<tr>
                  <td>{$row['order_id']}</td>
                  <td>{$row['username']}</td>
                  <td>{$row['email']}</td>
                  <td>{$row['address']}</td>
                  <td>{$row['product_name']}</td>
                  <td>{$row['quantity']}</td>
                  <td>\${$row['price']}</td>
                  <td>{$row['order_date']}</td>
                </tr>";
        }
      } else {
        echo "<tr><td colspan='8'>No orders found.</td></tr>";
      }
      ?>
    </tbody>
  </table>

</body>
</html>
