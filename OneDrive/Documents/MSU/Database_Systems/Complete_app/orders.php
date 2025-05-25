<?php
session_start();

// Include database connection
require 'config/db.php'; // Include the database connection from config/db.php
include 'includes/navigation.php';


// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user's orders
$sql = "SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$orders = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Orders</title>
    <link rel="stylesheet" href="landing_1.css"> <!-- Reuse your existing CSS -->
    <style>
        .orders-container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 20px;
            background: #fdfdfd;
            border-radius: 12px;
            box-shadow: 0 0 10px rgba(0,0,0,0.08);
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        .order-card {
            border: 1px solid #ddd;
            border-radius: 8px;
            margin-bottom: 20px;
            padding: 15px;
        }
        .order-card h3 {
            margin: 0 0 10px;
        }
        .order-item {
            margin-left: 20px;
        }
    </style>
</head>
<body>

    <div class="orders-container">
        <h2>Your Order History</h2>

        <?php if ($orders->num_rows > 0): ?>
            <?php while ($order = $orders->fetch_assoc()): ?>
                <div class="order-card">
                    <h3>Invoice #: <?= htmlspecialchars($order['invoice_number']) ?></h3>
                    <p><strong>Date:</strong> <?= htmlspecialchars($order['created_at']) ?></p>
                    <p><strong>Total:</strong> $<?= htmlspecialchars($order['total_price']) ?></p>
                    <p><strong>Status:</strong> <?= htmlspecialchars($order['order_status']) ?></p>

                    <?php
                    $order_id = $order['order_id'];
                    $item_stmt = $conn->prepare("
                        SELECT oi.*, p.pname 
                        FROM order_items oi 
                        JOIN products p ON oi.product_id = p.product_id 
                        WHERE oi.order_id = ?
                    ");
                    $item_stmt->bind_param("i", $order_id);
                    $item_stmt->execute();
                    $items = $item_stmt->get_result();
                    ?>

                    <div class="order-items">
                        <h4>Items:</h4>
                        <?php while ($item = $items->fetch_assoc()): ?>
                            <div class="order-item">
                                <?= htmlspecialchars($item['pname']) ?> - Quantity: <?= $item['quantity'] ?> - $<?= $item['price'] ?>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p style="text-align:center;">You haven't placed any orders yet.</p>
        <?php endif; ?>
    </div>
</body>
</html>
