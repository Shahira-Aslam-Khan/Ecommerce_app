<?php
session_start();

// Destroy the session
session_unset(); // Remove all session variables
session_destroy(); // Destroy the session

// Prevent caching of the page to avoid going back to a cached version
header("Cache-Control: no-store, no-cache, must-revalidate"); // HTTP 1.1.
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache"); // For HTTP/1.0
header("Location: login.php"); // Redirect to login page
exit;
?>
