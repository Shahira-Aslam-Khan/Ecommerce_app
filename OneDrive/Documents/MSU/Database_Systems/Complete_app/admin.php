<?php
session_start();

// Check if Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="container">
<h2>Welcome Admin - <?= htmlspecialchars($_SESSION['username']) ?></h2>

<ul>
    <li><a href="employee_management.html">Employee Management</a></li>
    <li><a href="product_page.php">View Products</a></li>
    <li><a href="check_stock_alerts.php">Check Stock Alerts</a></li>
    <li><a href="logout.php">Logout</a></li>
</ul>
</div>
</body>
</html>
