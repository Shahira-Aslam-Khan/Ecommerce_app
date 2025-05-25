<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
// For demo: set session variables if not already set
if (!isset($_SESSION['userName'])) {
    $_SESSION['userName'] = 'first_name';
}
if (!isset($_SESSION['userPicture'])) {
    $_SESSION['userPicture'] = '';
}

// Handle Add to Cart AJAX request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $product = $_POST['product_name'] ?? 'Unknown Product';
    // Here you would add to session or database
    echo json_encode(['success' => true, 'message' => "$product has been added to your cart!"]);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Premium Aloe Vera - Home</title>
    <link rel="stylesheet" href="landing_1.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
     <!-- Navigation Bar -->
    <nav class="navbar">
        <div class="logo">
            <a href="#home" style="text-decoration: none; color: inherit;"><h1        >Aloe Naturals</h1></a>
        </div>
        <div class="nav-links">
            <ul>
                <li><a href="#home" class="active">Home</a></li>
                <li><a href="product_page.php">Products</a></li>
                <li><a href="#about-aloe">About Us</a></li>
                <li><a href="#informative">Informative</a></li>
                <li><a href="#contact">Contact</a></li>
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

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="hero-content">
            <h1>Aloe Vera</h1>
            <p>Premium quality aloe vera for medicinal, cosmetic, and decorative uses</p>
            <button class="btn" id="exploreBtn">Explore Products</button>
        </div>
    </section>
    <!-- Benefits Section -->
    <section class="benefits">
        <div class="container">
            <h2>Benefits of Aloe Vera</h2>
            <div class="benefits-grid">
                <div class="benefit-card">
                    <img src="../Done/img/images.jpeg" alt="Skin Health">
                    <h3>Skin Health</h3>
                    <p>Soothes and hydrates skin, treats burns and reduces inflammation</p>
                </div>
                <div class="benefit-card">
                    <img src="../Done/img/large-aloe-vera-750x750.jpg" alt="Digestive Health">
                    <h3>Digestive Health</h3>
                    <p>Supports digestive system and helps with various digestive issues</p>
                </div>
                <div class="benefit-card">
                    <img src="../Done/img/aloe-vera-blog.jpg" alt="Cosmetic Uses">
                    <h3>Cosmetic Uses</h3>
                    <p>Natural ingredients for beauty products and skincare solutions</p>
                </div>
            </div>
        </div>
    </section>
    <!-- About Aloe Section -->
    <section class="about-aloe" id="about-aloe">
        <div class="container">
            <h2>About Our Aloe Vera</h2>
            <div class="about-content">
                <div class="about-text">
                    <p>At GreenGlow, our mission is simple: to empower healthy living through the pure, healing power of Aloe Vera. We believe that nature holds the key to vibrant skin, wellness, and beauty, and we’re committed to delivering it to you with honesty, care, and innovation.

                        Our Vision is to become a trusted global destination for aloe-inspired products that nourish, protect, and rejuvenate, inside and out.</p>
                    <h3>Purity:</h3>
                    <ul>
                        <li>We use high-quality ingredients that are gentle on your body and the planet.</li>
                    </ul>
                    <h3>Transparency:</h3>
                    <ul>
                        <li>What’s on the label is what’s inside—no compromises.</li>
                    </ul>
                     <h3>Sustainability:</h3>
                    <ul>
                        <li>We strive to promote eco-friendly practices in everything we do.</li>
                    </ul> <h3>Customer-Centricity:</h3>
                    <ul>
                        <li>Your wellness journey is at the heart of our story.</li>
                    </ul>
                    <h3>Our Story: </h3>
                    <ul>
                        <li> Born from a passion for natural remedies and a deep love for Aloe Vera, GreenGlow was founded to bridge the gap between traditional healing and modern living. From a handful of locally-crafted products to a vibrant online marketplace, we continue to grow—always staying true to our natural roots./li>
                    </ul>
                       <h3>Why Choose Us? </h3>
                    <ul>
                        <li>From soothing gels and revitalizing teas to luxurious skincare and aromatherapy essentials, GreenGlow offers an exclusive Aloe Vera collection you won't find anywhere else. Every product is carefully curated for quality, effectiveness, and your peace of mind.</li>
                    </ul>
                  
                </div>
                <div class="about-image">
                    <img src="../Done/img/large-aloe-vera-750x750.jpg" alt="Aloe Vera Plant">
                </div>
            </div>
        </div>
    </section>
    <!-- Products Section -->
    <section class="products" id="products">
        <div class="container">
            <h2>Our Aloe Vera Products</h2>
            <div class="product-cards">
                <div class="product-card">
                    <div class="product-image">
                        <img src="../Done/img/images (1).jpeg" alt="Aloe Vera Plant">
                        <div class="product-overlay"></div>
                    </div>
                    <h3>Aloe Vera Gel</h3>
                    <p>Pure extracted aloe vera gel</p>
                    <p class="price">$19.99</p>
                    <button class="btn add-to-cart">Add to Cart</button>
                </div>
                <div class="product-card">
                    <div class="product-image">
                        <img src="../Done/img/aloe-vera-green-leaves-on-white-background-ai-generated-photo.jpg" alt="Aloe Vera Extract">
                        <div class="product-overlay"></div>
                    </div>
                    <h3>Aloe Vera Extract</h3>
                    <p>Concentrated aloe vera extract</p>
                    <p class="price">$29.99</p>
                    <button class="btn add-to-cart">Add to Cart</button>
                </div>
            </div>
        </div>
    </section>
    <!-- Informative Section -->
    <section class="informative" id="informative">
        <div class="container">
            <h2>Informative Insights on Aloe Vera</h2>
            <div class="informative-content">
                <div class="info-text">
                    <p>Aloe vera is a versatile plant with numerous health and cosmetic benefits. It is widely used in skincare products, health supplements, and as a natural remedy for various ailments.</p>
                </div>
                <div class="info-image">
                    <img src="../Done/img/aloe-vera-green-leaves-on-white-background-ai-generated-photo.jpg" alt="Aloe Vera Info">
                </div>
            </div>
        </div>
    </section>
    <!-- Gallery Section -->
    <section class="gallery">
        <div class="container">
            <h2>Gallery</h2>
            <p>Explore our premium aloe vera products and natural ingredients</p>
            <div class="gallery-grid">
                <div class="gallery-item">
                    <img src="../Done/img/aloe_leaf.jpg" alt="Aloe Vera Leaf">
                    <div class="gallery-overlay">
                        <div class="gallery-info">
                            <h3>Fresh Aloe</h3>
                            <p>Natural aloe vera leaf with water droplets</p>
                        </div>
                    </div>
                </div>
                <div class="gallery-item">
                    <img src="../Done/img/true-aloe-vera.jpg" alt="Aloe Vera Plant">
                    <div class="gallery-overlay">
                        <div class="gallery-info">
                            <h3>Potted Aloe</h3>
                            <p>Healthy aloe vera plant in home setting</p>
                        </div>
                    </div>
                </div>
                <div class="gallery-item">
                    <img src="../Done/img/image 3.jpg" alt="Aloe Vera Cosmetic">
                    <div class="gallery-overlay">
                        <div class="gallery-info">
                            <h3>Natural Cosmetics</h3>
                            <p>Aloe vera based beauty products</p>
                        </div>
                    </div>
                </div>
                <div class="gallery-item">
                    <img src="../Done/img/images (5).jpeg" alt="Aloe Vera Products">
                    <div class="gallery-overlay">
                        <div class="gallery-info">
                            <h3>Aloe Products</h3>
                            <p>Natural aloe vera extracts and gel</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Contact Section -->
    <section id="contact"></section>
    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-logo">
                    <h2>Aloe Naturals</h2>
                    <p>Premium quality aloe vera products for your health and beauty needs.</p>
                </div>
                <div class="footer-links">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="#home">Home</a></li>
                        <li><a href="product_page.php">Products</a></li>
                        <li><a href="#about-aloe">About Us</a></li>
                        <li><a href="#informative">Informative</a></li>
                        <li><a href="#contact">Contact</a></li>
                    </ul>
                </div>
                <div class="footer-contact">
                    <h3>Contact Us</h3>
                    <p><i class="fas fa-map-marker-alt"></i>Aloe Way, Green Valley, XX XXXX</p>
                    <p><i class="fas fa-phone"></i> +1 (xxx) xxx-xxxx</p>
                    <p><i class="fas fa-envelope"></i> info@aloenaturals.com</p>
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-pinterest"></i></a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 Aloe Naturals. All rights reserved.</p>
            </div>
        </div>
    </footer>
    <script>
    // Minimal JS for smooth scroll and Add to Cart AJAX
    document.addEventListener('DOMContentLoaded', function() {
        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const targetId = this.getAttribute('href');
                if (targetId === '#') return;
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 80,
                        behavior: 'smooth'
                    });
                }
            });
        });
        // Explore Products button
        const exploreBtn = document.getElementById('exploreBtn');
        if (exploreBtn) {
            exploreBtn.addEventListener('click', function() {
                const productsSection = document.querySelector('.products');
                if (productsSection) {
                    window.scrollTo({
                        top: productsSection.offsetTop - 80,
                        behavior: 'smooth'
                    });
                }
            });
        }
        // Add to Cart AJAX
        document.querySelectorAll('.add-to-cart').forEach(btn => {
            btn.addEventListener('click', function() {
                const productName = this.parentElement.querySelector('h3').textContent;
                fetch('landing_1.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                    body: 'add_to_cart=1&product_name=' + encodeURIComponent(productName)
                })
                .then(response => response.json())
                .then(data => {
                    alert(data.message);
                });
            });
        });
    });
    </script>
</body>
</html>
