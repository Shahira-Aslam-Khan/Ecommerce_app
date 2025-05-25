<?php
session_start();  // Start the session

// Include the database connection file with the correct relative path
include 'config/db.php';  // Updated path

$sessionId = session_id(); // Get current session ID

// Delete cart items from the database for this session
$deleteStmt = $conn->prepare("DELETE FROM cart WHERE session_id = ?");
if ($deleteStmt === false) {
    die("Error in SQL query: " . $conn->error);  // Debugging: check SQL error
}
$deleteStmt->bind_param("s", $sessionId);
$deleteStmt->execute();

// Clear the cart from the session
unset($_SESSION['cart']);

// Redirect back to the cart page (or wherever you want)
header("Location: add_to_cart.php");
exit();
?>
