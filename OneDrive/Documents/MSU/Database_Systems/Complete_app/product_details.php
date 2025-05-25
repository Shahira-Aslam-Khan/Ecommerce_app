<?php
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'includes/header.php';
include 'includes/navigation.php';
include 'config/db.php';

$productId = $_GET['id'] ?? null;
if ($productId !== null) {
    $stmt = $conn->prepare("SELECT * FROM products WHERE product_id = ?");
    $stmt->bind_param("s", $productId);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();
    if (!$product) {
        die("Product not found.");
    }
} else {
    die("No product ID provided.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($product['pname']) ?> - Product Details</title>
    <link rel="stylesheet" href="product_details_style.css">
</head>
<body>

<div class="product-container">
    <a href="product_page.php" class="back-arrow">&#8592; Back to Products</a>

    <img src="images/<?= htmlspecialchars($product['image_url']) ?>" alt="<?= htmlspecialchars($product['pname']) ?>">
    
    <h2><?= htmlspecialchars($product['pname']) ?></h2>
    <p><?= htmlspecialchars($product['product_description']) ?></p>
    <p><strong>Stock Left:</strong> <?= $product['stock_level'] ?? 'N/A' ?></p>
    <p><strong>Price:</strong> $<?= number_format($product['price'], 2) ?></p>
    <p><strong>Product ID:</strong> <?= $product['product_id'] ?></p>

    <form action="add_to_cart.php" method="post" class="quantity-controls">
        <input type="hidden" name="product_id" value="<?= $product['product_id'] ?>">
        
        <button type="button" onclick="updateQuantity(-1)">-</button>
        <input type="text" id="quantity" name="quantity" value="1" size="2" readonly>
        <button type="button" onclick="updateQuantity(1)">+</button>
        
        <br><br>
        <button type="submit">Add to Cart</button>
    </form>
</div>

<script>
    let quantityInput = document.getElementById('quantity');
    function updateQuantity(change) {
        let current = parseInt(quantityInput.value);
        if (!isNaN(current)) {
            let updated = current + change;
            if (updated >= 1) {
                quantityInput.value = updated;
            }
        }
    }
</script>

</body>
</html>

<?php include 'includes/footer.php'; ?>
