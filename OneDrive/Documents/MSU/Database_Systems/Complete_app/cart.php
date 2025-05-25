<?php
session_start();

// Initialize cart if not set
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle quantity update
if (isset($_POST['update_cart'])) {
    foreach ($_POST['quantities'] as $index => $qty) {
        if ($qty <= 0) {
            unset($_SESSION['cart'][$index]);
        } else {
            $_SESSION['cart'][$index]['quantity'] = $qty;
        }
    }
    $_SESSION['cart'] = array_values($_SESSION['cart']); // Reindex array
    header('Location: cart.php');
    exit();
}

// Handle single item removal
if (isset($_GET['remove'])) {
    $remove_index = $_GET['remove'];
    if (isset($_SESSION['cart'][$remove_index])) {
        unset($_SESSION['cart'][$remove_index]);
        $_SESSION['cart'] = array_values($_SESSION['cart']); // Reindex
    }
    header('Location: cart.php');
    exit();
}

// Handle clear cart
if (isset($_POST['clear_cart'])) {
    $_SESSION['cart'] = [];
    header('Location: cart.php');
    exit();
}

$cart = $_SESSION['cart'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Your Cart</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .table-wrapper {
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 800px;
        }
        th, td {
            border: 1px solid black;
            padding: 10px;
            text-align: center;
        }
        .actions {
            margin-top: 20px;
        }
        .actions form,
        .actions a {
            display: inline-block;
            margin-right: 10px;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Your Cart</h2>

    <?php if (empty($cart)) : ?>
        <p>Your cart is empty.</p>
    <?php else : ?>
        <form method="POST" action="cart.php">
            <div class="table-wrapper">
                <table>
                    <tr>
                        <th>Image</th>
                        <th>Product Name</th>
                        <th>Price ($)</th>
                        <th>Quantity</th>
                        <th>Total ($)</th>
                        <th>Action</th>
                    </tr>
                    <?php foreach ($cart as $index => $item) : ?>
                    <tr>
                        <td>
                            <?php if (!empty($item['image_url'])): ?>
                                <img src="<?php echo htmlspecialchars($item['image_url']); ?>" alt="Product Image" width="80">
                            <?php else: ?>
                                No image
                            <?php endif; ?>
                        </td>
                        <td><?php echo htmlspecialchars($item['pname']); ?></td>
                        <td><?php echo htmlspecialchars($item['price']); ?></td>
                        <td>
                            <input type="number" name="quantities[<?php echo $index; ?>]" value="<?php echo $item['quantity']; ?>" min="0">
                        </td>
                        <td><?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                        <td>
                            <a href="cart.php?remove=<?php echo $index; ?>" onclick="return confirm('Remove this item?')">❌ Remove</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </table>
            </div>

            <div class="actions">
                <button type="submit" name="update_cart">🔄 Update Cart</button>
                <button type="submit" name="clear_cart" onclick="return confirm('Are you sure you want to clear the cart?');">🗑️ Clear Cart</button>
                <a href="checkout.php"><button type="button">✅ Proceed to Checkout</button></a>
            </div>
        </form>
    <?php endif; ?>
</div>
</body>
</html>
