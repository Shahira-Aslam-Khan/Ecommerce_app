<?php
session_start();

// Check if Employee
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'employee') {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Employee Dashboard</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="container">
<h2>Welcome Employee - <?= htmlspecialchars($_SESSION['username']) ?></h2>

<ul>
    <li><a href="product_modification.html">Add/Remove Products</a></li>
    <li><a href="search_product.html">Search Products</a></li>
    <li><a href="update_stock.html">Update Stock</a></li>
    <li><a href="check_stock_alerts.php">Check Stock Alerts</a></li>
    <li><a href="category.php">Add Category</a></li>
    <li><a href="logout.php">Logout</a></li>
</ul>
</div>
</body>
</html>
