<?php
session_start();


// Error reporting for development (disable in production)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Database credentials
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
$first_name = $last_name = $email = ''; // Default empty values for retaining input data

if (isset($_GET['registered']) && $_GET['registered'] == '1') {
    $alert = "Registration successful! Please log in.";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Registration handler
    if (isset($_POST['register'])) {
        $first_name = trim($_POST['first_name']);
        $last_name = trim($_POST['last_name']);
        $email = trim($_POST['email']);
        $password = $_POST['password'];
        $role = 'customer';

        // Validate names
        if (!preg_match("/^[A-Za-z]+$/", $first_name) || !preg_match("/^[A-Za-z]+$/", $last_name)) {
            $alert = "First and last names should only contain letters (A-Z, a-z).";
        }
        // Validate email
        elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || !preg_match("/\.(com|edu|org|net)$/", $email)) {
            $alert = "Enter a valid email address with a proper domain ending (.com/.edu/.org/.net).";
        }
        // Validate password
        elseif (!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.{8,})(?=(?:[^@#%&*!]*[@#%&*!]){1}[^@#%&*!]*$).*/", $password)) {
            $alert = "Password must be at least 8 characters, include 1 uppercase, 1 lowercase, 1 digit, and exactly 1 special character.";
        } else {
            $hashed = password_hash($password, PASSWORD_BCRYPT);

            try {
                $stmt = $conn->prepare("INSERT INTO users (first_name, last_name, email, password, role) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$first_name, $last_name, $email, $hashed, $role]);

                // Redirect to prevent resubmission
                header("Location: login.php?registered=1");
                exit();
            } catch (PDOException $e) {
                $alert = "Error: Email may already be registered.";
            }
        }
    }

    // Login handler
    if (isset($_POST['login'])) {
        $email = trim($_POST['email']);
        $password = $_POST['password'];

        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['role'] = $user['role'];

            switch ($user['role']) {
                case 'admin':
                    header("Location: admin.php");
                    break;
                case 'business manager':
                    header("Location: business_manager_dashboard.php");
                    break;
                case 'employee':
                    header("Location: employee_dashboard.php");
                    break;
                case 'customer':
                default:
                    header("Location: landing_1.php");
                    break;
            }
            exit();
        } else {
            $alert = "Invalid email or password.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login & Signup - Premium Aloe Vera</title>
  <link rel="stylesheet" type="text/css" href="styles.css" />
</head>
<body>
  <div class="container">
    <div class="forms-container">
      <div class="signin-signup">

        <?php if (!empty($alert)): ?>
          <div class="alert"><?php echo $alert; ?></div>
        <?php endif; ?>

        <!-- Login Form -->
        <form action="login.php" method="POST" class="sign-in-form">
          <h2 class="title">Sign In</h2>
          <div class="input-field">
            <input type="email" name="email" placeholder="Email" required />
          </div>
          <div class="input-field">
            <input type="password" name="password" placeholder="Password" required />
          </div>
          <input type="submit" name="login" value="Login" class="btn solid" />
        </form>

        <!-- Registration Form -->
        <form action="login.php" method="POST" class="sign-up-form">
          <h2 class="title">Sign Up</h2>
          <div class="input-field">
            <input type="text" name="first_name" placeholder="First Name" value="<?php echo htmlspecialchars($first_name); ?>" required />
          </div>
          <div class="input-field">
            <input type="text" name="last_name" placeholder="Last Name" value="<?php echo htmlspecialchars($last_name); ?>" required />
          </div>
          <div class="input-field">
            <input type="email" name="email" placeholder="Email" value="<?php echo htmlspecialchars($email); ?>" required />
          </div>
          <div class="input-field">
            <input type="password" name="password" placeholder="Password" required />
          </div>
          <input type="submit" name="register" value="Sign Up" class="btn solid" />
        </form>
      </div>
    </div>
  </div>
</body>
</html>
