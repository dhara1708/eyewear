<?php
// Include your database connection file
include 'db10.php'; 

// Query to get total revenue
$query_revenue = "SELECT SUM(order_amount) AS total_revenue FROM orders";
$result_revenue = mysqli_query($conn, $query_revenue);
$row_revenue = mysqli_fetch_assoc($result_revenue);
$total_revenue = $row_revenue['total_revenue'];

// Query to get total orders
$query_orders = "SELECT COUNT(*) AS total_orders FROM orders";
$result_orders = mysqli_query($conn, $query_orders);
$row_orders = mysqli_fetch_assoc($result_orders);
$total_orders = $row_orders['total_orders'];

// Query to get total customers
$query_customers = "SELECT COUNT(*) AS total_customers FROM final";
$result_customers = mysqli_query($conn, $query_customers);
$row_customers = mysqli_fetch_assoc($result_customers);
$total_customers = $row_customers['total_customers'];

// Query to get pending deliveries
$query_pending = "SELECT COUNT(*) AS pending_deliveries FROM orders WHERE status = 'pending'";
$result_pending = mysqli_query($conn, $query_pending);
$row_pending = mysqli_fetch_assoc($result_pending);
$pending_deliveries = $row_pending['pending_deliveries'];

// Query for revenue per month
$query_monthly_revenue = "SELECT MONTH(order_date) AS month, SUM(order_amount) AS monthly_revenue 
                          FROM orders GROUP BY MONTH(order_date) ORDER BY MONTH(order_date)";
$result_monthly_revenue = mysqli_query($conn, $query_monthly_revenue);
$monthly_revenue = [];
while ($row = mysqli_fetch_assoc($result_monthly_revenue)) {
    $monthly_revenue[] = $row;
}

// Return the data as a JSON response
echo json_encode([
    'total_revenue' => $total_revenue,
    'total_orders' => $total_orders,
    'total_customers' => $total_customers,
    'pending_deliveries' => $pending_deliveries,
    'monthly_revenue' => $monthly_revenue
]);

// Close the database connection
mysqli_close($conn);
?>
