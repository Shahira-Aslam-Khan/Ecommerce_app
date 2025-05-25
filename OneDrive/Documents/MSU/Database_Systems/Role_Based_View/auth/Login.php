<?php
session_start();
require_once("../config/db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $password = $_POST["password"];

    $stmt = $conn->prepare("SELECT email, role, password FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->bind_result($email, $role, $hashed_pass);
    $stmt->fetch();

    if (password_verify($password, $hashed_pass)) {
        $_SESSION['user_id'] = $email;
        $_SESSION['role'] = $role;

        if ($role === "user") {
            header("Location: ../User/dashboard1.php");
        } else {
            header("Location: ../Employee/dashboard2.php");
        }
    } else {
        echo "Invalid login.";
    }

    $stmt->close();
}
?>
<form method="post">
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit">Login</button>
</form>