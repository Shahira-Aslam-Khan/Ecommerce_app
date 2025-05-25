<?php
include 'includes/header.php';
include 'config/db.php';

$where = "";
$params = [];
$types = "";

// Filtering Logic
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['category_id'])) {
        $category_id = (int)$_POST['category_id'];
        $where = "WHERE products.category_id = ?";
        $types = "i";
        $params[] = $category_id;
    } elseif (!empty($_POST['price'])) {
        $price = (float)$_POST['price'];
        $where = "WHERE products.price <= ?";
        $types = "d";
        $params[] = $price;
    }
}

// Product List Query (with category name)
$sql = "SELECT products.product_id, products.pname, products.product_description, 
               products.price, products.image_url, products.stock_level, categories.category
        FROM products
        LEFT JOIN categories ON products.category_id = categories.category_id
        $where";
$stmt = $conn->prepare($sql);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Products</title>
  <link rel="stylesheet" href="products.css">
</head>
<body>

<h1>Our Products</h1>

<!-- Filter Form -->
<form method="post" action="product.php" class="filter-form">
    <select name="category_id" id="category">
        <option value="">-- Select Category --</option>
        <option value="1">Skincare & Beauty</option>
        <option value="2">Hair Care</option>
        <option value="3">Health & Wellness</option>
        <option value="4">Personal Care</option>
        <option value="5">Specialty Items</option>
        <option value="6">Home & Aromatherapy</option>
    </select>

    <input type="number" name="price" placeholder="Enter max price" min="0" step="0.01">
    <button type="submit">Apply Filter</button>
</form>

<form action="../Help/help/help.php" method="get">
    <input type="image" src="images/help.jpg" alt="Help" class="img1_position" name="help">
</form>
<a href="products.php" class="clear_filter">Clear</a>

<!-- Products Gallery -->
<div class="gallery">
<?php if ($result->num_rows > 0): ?>
    <?php while ($row = $result->fetch_assoc()): ?>
        <a href="product.php?id=<?= urlencode($row['product_id']) ?>" class="product_link">
            <div class="product">
                <img src="images/<?= htmlspecialchars($row['image_url']) ?>" alt="<?= htmlspecialchars($row['pname']) ?>">
                <div class="product-info">
                    <h2><?= htmlspecialchars($row['pname']) ?></h2>
                    <p>$<?= number_format($row['price'], 2) ?></p>
                </div>
            </div>
        </a>
    <?php endwhile; ?>
<?php else: ?>
    <p>No products found matching your filter.</p>
<?php endif; ?>
</div>

<!-- Product Detail View -->
<?php
if (isset($_GET['id'])):
    $productId = (int)$_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM products WHERE product_id = ?");
    $stmt->bind_param("i", $productId);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();
    if ($product):
?>
<div class="product-container">
    <a href="products.php" class="back-arrow">&#8592; Back to Products</a>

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
        let updated = current + change;
        if (updated >= 1) {
            quantityInput.value = updated;
        }
    }
</script>
<?php endif; endif; ?>

</body>
</html>
<?php include 'includes/footer.php'; ?>
