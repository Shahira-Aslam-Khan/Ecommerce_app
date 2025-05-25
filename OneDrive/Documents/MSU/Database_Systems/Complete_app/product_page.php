<?php
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'includes/navigation.php';
include 'config/db.php';

$where = "";
$params = [];
$types = "";

// Filtering Logic
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['category_id'])) {
        $category_id = (int)$_POST['category_id'];
        $where = "WHERE products.category_id = ?";
        $types .= "i";
        $params[] = $category_id;
    } elseif (!empty($_POST['price'])) {
        $price = (float)$_POST['price'];
        $where = "WHERE price <= ?";
        $types .= "d";
        $params[] = $price;
    }
}

$sql = "SELECT product_id, pname, product_description, price, image_url FROM products $where";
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
  <title>Product Page</title>
  <link rel="stylesheet" href="prouct_page.css">
</head>
<body>

<h1>Our Products</h1>

<!-- Filter Form -->
<form method="post" action="product_page.php" class="filter-form">
    <select name="category_id">
        <option value="">-- Select Category --</option>
        <option value="1">Skincare & Beauty</option>
        <option value="2">Hair Care</option>
        <option value="3">Health & Wellness</option>
        <option value="4">Personal Care</option>
        <option value="5">Specialty Items</option>
        <option value="6">Home & Aromatherapy</option>
    </select>
    <br><br>
    <input type="number" name="price" placeholder="Enter maximum price" min="0" step="0.01">
    <br><br>
    <button type="submit">Apply Filter</button>
</form>

<a href="product_page.php" class="clear_filter">Clear</a>

<!-- Products Gallery -->
<div class="gallery">
  <?php if ($result->num_rows > 0): ?>
    <?php while ($row = $result->fetch_assoc()): ?>
      <a href="product_details.php?id=<?= urlencode($row['product_id']) ?>" class="product_link">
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

</body>
</html>

<?php include 'includes/footer.php'; ?>
