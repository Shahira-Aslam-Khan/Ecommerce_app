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

$where = "WHERE 1=1";
if (!empty($selected_month)) {
    $where .= " AND DATE_FORMAT(o.created_at, '%Y-%m') = '$selected_month'";
}

// Fetch product sales data
$query = "
    SELECT p.product_id, p.pname, c.category AS category_name, p.price,
           IFNULL(SUM(oi.quantity), 0) AS total_quantity_sold,
           p.stock_level AS current_stock,
           IFNULL(SUM(oi.quantity * p.price), 0) AS total_revenue
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.category_id
    LEFT JOIN order_items oi ON p.product_id = oi.product_id
    LEFT JOIN orders o ON oi.order_id = o.order_id
    $where
    GROUP BY p.product_id
    ORDER BY total_quantity_sold DESC
";

$result = $conn->query($query);

$products = [];
$totalRevenue = 0;
$totalQuantitySold = 0;

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
        $totalRevenue += $row['total_revenue'];
        $totalQuantitySold += $row['total_quantity_sold'];
    }
} else {
    echo "Error: " . $conn->error;
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Product Sales Report</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="container">
    <h2>Product Sales Report</h2>

    <form method="post">
        <label>Select Month:</label>
        <select name="month">
            <option value="">-- All Time Sales --</option>
            <?php foreach ($months as $month): ?>
                <option value="<?= $month ?>" <?= $selected_month == $month ? 'selected' : '' ?>><?= $month ?></option>
            <?php endforeach; ?>
        </select>

        <button type="submit">Filter</button>
    </form>

    <br>

    <?php if (!empty($products)): ?>
    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>Product ID</th>
                <th>Product Name</th>
                <th>Category</th>
                <th>Current Stock</th>
                <th>Total Quantity Sold</th>
                <th>Total Revenue</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $product): ?>
            <tr>
                <td><?= $product['product_id'] ?></td>
                <td><?= $product['pname'] ?></td>
                <td><?= $product['category_name'] ?></td>
                <td><?= $product['current_stock'] ?></td>
                <td><?= $product['total_quantity_sold'] ?></td>
                <td>$<?= number_format($product['total_revenue'], 2) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h3>Summary:</h3>
    <ul>
        <li><strong>Total Revenue:</strong> $<?= number_format($totalRevenue, 2) ?></li>
        <li><strong>Total Quantity Sold:</strong> <?= $totalQuantitySold ?></li>
    </ul>

    <?php else: ?>
        <p>No products found for the selected criteria!</p>
    <?php endif; ?>

</div>
</body>
</html>
<?php $conn->close(); ?>
