<?php
session_start();
$conn = new mysqli("localhost", "root", "", "project");

if (!isset($_SESSION['user'])) {
    echo "<script>alert('Please log in to view order history'); window.location.href='log1.html';</script>";
    exit;
}

$user_email = $_SESSION['user']['email'];
$sql = "SELECT product_name, price, quantity, image, order_time FROM orders WHERE email = ? ORDER BY id DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $user_email);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Your Order History</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
  <style>
    * {
      box-sizing: border-box;
    }

    body {
      font-family: 'Poppins', sans-serif;
      margin: 0;
      padding: 40px 20px;
      background: linear-gradient(to right, #ece9e6, #ffffff);
      color: #333;
      animation: fadeIn 0.8s ease-in-out;
    }

    h1 {
      text-align: center;
      font-size: 36px;
      color: #2c3e50;
      margin-bottom: 40px;
      animation: slideDown 0.6s ease-in-out;
    }

    table {
      width: 95%;
      max-width: 1200px;
      margin: auto;
      border-collapse: collapse;
      box-shadow: 0 8px 20px rgba(0,0,0,0.08);
      background-color: #fff;
      animation: fadeInUp 0.7s ease-in-out;
    }

    th, td {
      padding: 16px 18px;
      border-bottom: 1px solid #f0f0f0;
      text-align: center;
      vertical-align: middle;
    }

    th {
      background-color: #f8f8f8;
      color: #444;
      font-weight: 600;
    }

    td img {
      width: 60px;
      height: 60px;
      object-fit: cover;
      border-radius: 8px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }

    tr:hover td {
      background-color: #fafafa;
    }

    .back {
      text-align: center;
      margin-top: 20px;
    }

    .back a {
      color: #3498db;
      font-weight: 500;
      text-decoration: none;
      transition: color 0.3s;
    }

    .back a:hover {
      color: #1d6fa5;
      text-decoration: underline;
    }

    /* Animations */
    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }

    @keyframes slideDown {
      from {
        opacity: 0;
        transform: translateY(-30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @media (max-width: 700px) {
      td, th {
        font-size: 13px;
        padding: 10px;
      }

      td img {
        width: 45px;
        height: 45px;
      }
    }
  </style>
</head>
<body>

  <h1>Your Order History</h1>

  <table>
    <thead>
      <tr>
        <th>Image</th>
        <th>Product</th>
        <th>Price</th>
        <th>Quantity</th>
        <th>Ordered At</th>
      </tr>
    </thead>
    <tbody>
      <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
          <tr>
            <td><img src="<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['product_name']) ?>"></td>
            <td><?= htmlspecialchars($row['product_name']) ?></td>
            <td>₹<?= number_format($row['price'], 2) ?></td>
            <td><?= $row['quantity'] ?></td>
            <td><?= date('d M Y, h:i A', strtotime($row['order_time'])) ?></td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="5">You have no orders yet.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>

  <div class="back">
    <a href="index.html">&larr; Back to Home</a>
  </div>

</body>
</html>
