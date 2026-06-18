<?php

require_once 'includes/db.php';
require_once 'includes/functions.php';

// Check if user is logged in
if (!isLoggedIn()) {
    redirect('login.php?redirect=wishlist.php');
}

// Get wishlist items
$wishlist_items = getWishlistItems($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wishlist - Foodie Restaurant</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar" style="position: fixed !important; top: 0; left: 0; right: 0; width: 100%; z-index: 1000;">
        <div class="container navbar-container">
            <a href="index.php" class="navbar-brand">
                🍕 The Bagh<span>Restaurant</span>
            </a>
            <div class="navbar-toggle" onclick="toggleMobileMenu()">☰</div>
            <ul class="navbar-menu">
                <li><a href="index.php" class="navbar-link">Home</a></li>
                <li><a href="menu.php" class="navbar-link">Menu</a></li>
                <li><a href="about.php" class="navbar-link">About</a></li>
                <li><a href="contact.php" class="navbar-link">Contact</a></li>
                <li><a href="wishlist.php" class="navbar-link active">Wishlist</a></li>
                <li><a href="orders.php" class="navbar-link">My Orders</a></li>
                <li><a href="logout.php" class="navbar-link">Logout</a></li>
            </ul>
            <div class="navbar-actions">
                <button class="theme-toggle" onclick="toggleDarkMode()">🌙</button>
                <a href="cart.php" class="cart-icon">
                    🛒
                    <span class="cart-badge"><?php echo getCartCount(); ?></span>
                </a>
            </div>
        </div>
    </nav>

    <!-- Wishlist Section -->
    <section class="section">
        <div class="container">
            <h1 class="section-title">My Wishlist</h1>
            <p class="section-subtitle">Your favorite items saved for later</p>

            <?php if (empty($wishlist_items)): ?>
                <div class="text-center" style="padding: 50px;">
                    <div style="font-size: 64px; margin-bottom: 20px;">❤️</div>
                    <h3 style="margin-bottom: 20px;">Your wishlist is empty</h3>
                    <a href="menu.php" class="btn btn-primary">Browse Menu</a>
                </div>
            <?php else: ?>
                <div class="dishes-grid">
                    <?php foreach ($wishlist_items as $item): ?>
                        <div class="dish-card" data-category="<?php echo $item['category']; ?>" data-name="<?php echo $item['name']; ?>">
                            <img src="assets/images/food/<?php echo $item['image'] ?: 'placeholder.jpg'; ?>" alt="<?php echo $item['name']; ?>" class="dish-image">
                            <div class="dish-content">
                                <div class="dish-category"><?php echo $item['category']; ?></div>
                                <h3 class="dish-name"><?php echo $item['name']; ?></h3>
                                <p style="color: var(--text-light); font-size: 14px; margin-bottom: 10px;"><?php echo substr($item['description'], 0, 80); ?>...</p>
                                <div class="dish-rating">
                                    <?php echo str_repeat('⭐', round($item['rating'])); ?>
                                    <span>(<?php echo $item['rating']; ?>)</span>
                                </div>
                                <div class="dish-price"><?php echo formatPrice($item['price']); ?></div>
                                <div class="dish-actions">
                                    <button onclick="addToCart(<?php echo $item['id']; ?>)" class="btn btn-primary btn-sm">Add to Cart</button>
                                    <button onclick="removeFromWishlist(<?php echo $item['id']; ?>)" class="btn btn-outline btn-sm">Remove</button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>Foodie Restaurant</h3>
                    <p style="color: #bdc3c7; line-height: 1.8;">Delicious food delivered to your doorstep. We serve the best quality food with love and care.</p>
                </div>
                <div class="footer-section">
                    <h3>Quick Links</h3>
                    <div class="footer-links">
                        <a href="index.php">Home</a>
                        <a href="menu.php">Menu</a>
                        <a href="about.php">About Us</a>
                        <a href="contact.php">Contact</a>
                    </div>
                </div>
                <div class="footer-section">
                    <h3>Contact Info</h3>
                    <div class="footer-links">
                        <a href="#">📍 123 Food Street, City</a>
                        <a href="#">📞 +1 234 567 890</a>
                        <a href="#">✉️ info@foodie.com</a>
                    </div>
                </div>
                <div class="footer-section">
                    <h3>Follow Us</h3>
                    <div class="social-links">
                        <a href="#" class="social-link">f</a>
                        <a href="#" class="social-link">t</a>
                        <a href="#" class="social-link">in</a>
                        <a href="#" class="social-link">ig</a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2024 Foodie Restaurant. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="assets/js/main.js"></script>
</body>
</html>
