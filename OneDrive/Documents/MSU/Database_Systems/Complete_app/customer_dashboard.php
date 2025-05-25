<?php
session_start();

// Check if Customer
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header("Location: login.html");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Customer Dashboard</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="container">
<h2>Welcome Customer - <?= htmlspecialchars($_SESSION['username']) ?></h2>

<ul>
    <li><a href="products.php">Shop Products</a></li>
    <li><a href="cart.php">View Cart</a></li>
    <li><a href="Order_history.php">Order History</a></li>
    <li><a href="logout.php">Logout</a></li>
</ul>
</div>
</body>
</html>
