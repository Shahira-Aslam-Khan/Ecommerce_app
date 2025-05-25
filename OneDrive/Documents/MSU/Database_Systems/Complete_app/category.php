<?php
session_start();

// Optional: Ensure only logged-in admins can access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'employee') {
    header("Location: login.php");
    exit;
}

// DB config
$host = 'localhost';
$dbname = 'dandus3_ecommerce_db';
$username = 'dandus3';
$password = 'Bharath@123';

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

$alert = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category = trim($_POST['category']);

    if (empty($category)) {
        $alert = "Category name cannot be empty.";
    } else {
        try {
            $stmt = $conn->prepare("INSERT INTO categories (category) VALUES (?)");
            $stmt->execute([$category]);
            $alert = "Category added successfully!";
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $alert = "Category already exists.";
            } else {
                $alert = "Error: " . $e->getMessage();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Category</title>
    <style>
        body { font-family: Arial; background-color: #f8f8f8; padding: 20px; }
        .form-container { background: white; padding: 20px; max-width: 400px; margin: auto; border-radius: 8px; box-shadow: 0 0 10px #ccc; }
        input[type="text"], input[type="submit"] {
            width: 100%; padding: 10px; margin-top: 10px; border: 1px solid #ccc; border-radius: 4px;
        }
        input[type="submit"] { background-color: #28a745; color: white; cursor: pointer; }
        .alert { color: red; margin-top: 10px; }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Add New Category</h2>
        <?php if (!empty($alert)): ?>
            <div class="alert"><?php echo htmlspecialchars($alert); ?></div>
        <?php endif; ?>
        <form method="post" action="">
            <label for="category">Category Name:</label>
            <input type="text" name="category" id="category" required>
            <input type="submit" value="Add Category">
        </form>
    </div>
</body>
</html>
