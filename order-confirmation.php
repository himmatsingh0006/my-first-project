<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$order_id = isset($_GET['order_id']) ? $_GET['order_id'] : 0;

if ($order_id === 0) {
    redirect('menu.php');
}

// Get order details
$stmt = $db->prepare("SELECT o.*, u.full_name, u.email FROM orders o JOIN users u ON o.user_id = u.id WHERE o.id = ? AND o.user_id = ?");
$stmt->execute([$order_id, $_SESSION['user_id']]);
$order = $stmt->fetch();

if (!$order) {
    redirect('menu.php');
}

// Get order items
$stmt = $db->prepare("SELECT oi.*, p.name, p.image FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
$stmt->execute([$order_id]);
$order_items = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation - Foodie Restaurant</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar" style="position: fixed !important; top: 0; left: 0; right: 0; width: 100%; z-index: 1000;">
        <div class="container navbar-container">
            <a href="index.php" class="navbar-brand">
                🍕 Foodie<span>Restaurant</span>
            </a>
            <div class="navbar-toggle" onclick="toggleMobileMenu()">☰</div>
            <ul class="navbar-menu">
                <li><a href="index.php" class="navbar-link">Home</a></li>
                <li><a href="menu.php" class="navbar-link">Menu</a></li>
                <li><a href="about.php" class="navbar-link">About</a></li>
                <li><a href="contact.php" class="navbar-link">Contact</a></li>
                <li><a href="wishlist.php" class="navbar-link">Wishlist</a></li>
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

    <!-- Order Confirmation Section -->
    <section class="section">
        <div class="container" style="max-width: 800px;">
            <div class="review-card text-center">
                <div style="font-size: 64px; margin-bottom: 20px;">✅</div>
                <h1 style="margin-bottom: 20px;">Order Confirmed!</h1>
                <p style="color: var(--text-light); margin-bottom: 30px;">Thank you for your order. We're preparing your delicious food!</p>
                
                <div style="background-color: var(--bg-light); padding: 30px; border-radius: var(--radius); margin-bottom: 30px;">
                    <h3 style="margin-bottom: 20px;">Order Details</h3>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                        <span>Order Number:</span>
                        <strong><?php echo $order['order_number']; ?></strong>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                        <span>Status:</span>
                        <strong><?php echo getOrderStatusText($order['status']); ?></strong>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                        <span>Total Amount:</span>
                        <strong><?php echo formatPrice($order['total_amount']); ?></strong>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                        <span>Delivery Address:</span>
                        <strong><?php echo htmlspecialchars($order['delivery_address']); ?></strong>
                    </div>
                </div>
                
                <div class="d-flex gap-2 justify-center">
                    <a href="menu.php" class="btn btn-primary">Order More</a>
                    <a href="orders.php" class="btn btn-outline">View Orders</a>
                </div>
            </div>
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
