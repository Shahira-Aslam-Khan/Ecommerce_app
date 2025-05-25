<?php
session_start();

// Only allow Business Manager
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'business manager') {
    header("Location: login.html");
    exit;
}

// Database connection
$host = 'localhost';
$dbname = "dandus3_ecommerce_db"; // <-- Change this
$username = 'dandus3';
$password = 'Bharath@123';
$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch available months for dropdown
$date_query = "SELECT DISTINCT DATE_FORMAT(created_at, '%Y-%m') as month FROM orders ORDER BY month DESC";
$date_result = $conn->query($date_query);

$months = [];
while ($row = $date_result->fetch_assoc()) {
    $months[] = $row['month'];
}

// Handle filter
$selected_month = isset($_POST['month']) ? $_POST['month'] : '';
$selected_status = isset($_POST['order_status']) ? $_POST['order_status'] : '';

$where = "WHERE 1=1";
if (!empty($selected_month)) {
    $where .= " AND DATE_FORMAT(o.created_at, '%Y-%m') = '$selected_month'";
}
if (!empty($selected_status)) {
    $where .= " AND o.order_status = '$selected_status'";
}

// Fetch order-level data
$query = "
    SELECT o.user_id, o.order_id, o.created_at, o.total_price, o.order_status,
            (SELECT SUM(quantity) FROM order_items WHERE order_id = o.order_id) AS total_quantity
    FROM orders o
    $where
    ORDER BY o.created_at DESC";

$result = $conn->query($query);

// Prepare data
$orders = [];
$totalRevenue = 0;
$totalProducts = 0;
$totalOrders = 0;
$users = [];

while ($row = $result->fetch_assoc()) {
    $orders[] = $row;
    $totalRevenue += $row['total_price'];
    $totalOrders++;
    $users[] = $row['user_id'];
}

$uniqueUsers = count(array_unique($users));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sales Report</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="container">
    <h2>Sales Report (Business Manager)</h2>

    <form method="post">
        <label>Select Month:</label>
        <select name="month">
            <option value="">-- Lifetime Sales --</option>
            <?php foreach ($months as $month): ?>
                <option value="<?= $month ?>" <?= $selected_month == $month ? 'selected' : '' ?>><?= $month ?></option>
            <?php endforeach; ?>
        </select>

        <label>Select Order Status:</label>
        <select name="order_status">
            <option value="">All Status</option>
            <option value="pending" <?= $selected_status == 'pending' ? 'selected' : '' ?>>Pending</option>
            <option value="processing" <?= $selected_status == 'processing' ? 'selected' : '' ?>>Processing</option>
            <option value="shipped" <?= $selected_status == 'shipped' ? 'selected' : '' ?>>Shipped</option>
            <option value="delivered" <?= $selected_status == 'delivered' ? 'selected' : '' ?>>Delivered</option>
            <option value="cancelled" <?= $selected_status == 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
        </select>

        <button type="submit">Filter</button>
    </form>

    <br>

    <?php if (!empty($orders)): ?>
    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>User ID</th>
                <th>Order ID</th>
                <th>Created At</th>
                <th>Quantity</th>
                <th>Total Price ($)</th>
                <th>Order Status</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($orders as $order): ?>
            <tr>
                <td><?= $order['user_id'] ?></td>
                <td><?= $order['order_id'] ?></td>
                <td><?= $order['created_at'] ?></td>
                <td><?= $order['total_quantity'] ?></td>
                <td>$<?= number_format($order['total_price'], 2) ?></td>
                <td><?= ucfirst($order['order_status']) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h3>Summary:</h3>
    <ul>
        <li><strong>Total Revenue:</strong> $<?= number_format($totalRevenue, 2) ?></li>
        <li><strong>Total Orders:</strong> <?= $totalOrders ?></li>
        <li><strong>Total Users:</strong> <?= $uniqueUsers ?></li>
    </ul>

    <?php else: ?>
        <p>No sales found for selected criteria!</p>
    <?php endif; ?>

</div>
</body>
</html>
<?php $conn->close(); ?>
