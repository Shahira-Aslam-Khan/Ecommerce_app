 <!-- Navigation Bar -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Product Page</title>
  <style>
      /* Navigation Bar */
.navbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background-color: #fff;
    padding: 15px 50px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    position: sticky;
    top: 0;
    z-index: 100;
}

.logo {
    display: flex;
    align-items: center;
}

.logo-img {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    margin-right: 10px;
    object-fit: cover;
}

.logo h1 {
    color: #76b852;
    font-size: 24px;
    font-weight: 700;
}

.nav-links ul {
    display: flex;
    list-style: none;
}

.nav-links ul li {
    margin: 0 15px;
}

.nav-links ul li a {
    text-decoration: none;
    color: #555;
    font-weight: 500;
    transition: color 0.3s;
}

.nav-links ul li a:hover,
.nav-links ul li a.active {
    color: #76b852;
}

.user-profile {
    display: flex;
    align-items: center;
}

.user-img{
    height: 45px;
    width: 45px;
    border-radius: 100px;
}

.profile-icon {
    display: flex;
    align-items: center;
    margin-right: 20px;
    gap: 1rem;
}

.profile-icon i {
    font-size: 24px;
    color: #76b852;
    margin-right: 8px;
}

.profile-icon span {
    font-weight: 500;
}

.logout-btn {
    background-color: #f0f0f0;
    color: #555;
    padding: 8px 15px;
    border-radius: 5px;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s;
}

.logout-btn:hover {
    background-color: #e0e0e0;
}
  </style>
</head>
<body>
      <!-- Navigation Bar -->
    <nav class="navbar">
        <div class="logo">
            <a href="#home" style="text-decoration: none; color: inherit;"><h1        >Aloe Naturals</h1></a>
        </div>
        <div class="nav-links">
            <ul>
                <li><a href="landing_1.php#home" class="active">Home</a></li>
                <li><a href="product_page.php">Products</a></li>
                <li><a href="landing_1.php#about-aloe">About Us</a></li>
                <li><a href="landing_1.php#informative">Informative</a></li>
                <li><a href="landing_1.php#contact">Contact</a></li>
            </ul>
        </div>
        <div class="user-profile">
            <div class="profile-icon">
                <a href="help.php"><img src="../Done/images/help.jpg" class="user-img" alt="Help"></a>
            </div>
            <a href="orders.php" style="text-decoration: none; color: inherit; font-size: 18px;">Orders</a>
            
            <a href="logout.php" class="logout-btn" style="margin-left: 15px;">Logout</a>
        </div>
    </nav>
</body>
</html>