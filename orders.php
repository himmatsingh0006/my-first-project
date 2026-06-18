<?php

require_once 'includes/db.php';
require_once 'includes/functions.php';

// Check if user is logged in
if (!isLoggedIn()) {
    redirect('login.php?redirect=orders.php');
}

// Get user orders
$stmt = $db->prepare("SELECT o.*, p.payment_method, p.payment_status FROM orders o LEFT JOIN payments p ON o.id = p.order_id WHERE o.user_id = ? ORDER BY o.order_date DESC");
$stmt->execute([$_SESSION['user_id']]);
$orders = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders - Foodie Restaurant</title>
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
                <li><a href="orders.php" class="navbar-link active">My Orders</a></li>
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

    <!-- Orders Section -->
    <section class="section">
        <div class="container">
            <h1 class="section-title">My Orders</h1>
            <p class="section-subtitle">Track and manage your orders</p>

            <?php if (empty($orders)): ?>
                <div class="text-center" style="padding: 50px;">
                    <div style="font-size: 64px; margin-bottom: 20px;">📦</div>
                    <h3 style="margin-bottom: 20px;">No orders yet</h3>
                    <a href="menu.php" class="btn btn-primary">Browse Menu</a>
                </div>
            <?php else: ?>
                <div style="background-color: var(--bg-white); border-radius: var(--radius-lg); padding: 30px; box-shadow: var(--shadow);">
                    <?php foreach ($orders as $order): ?>
                        <div style="border: 1px solid var(--border-color); border-radius: var(--radius); padding: 20px; margin-bottom: 20px;">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; flex-wrap: wrap; gap: 10px;">
                                <div>
                                    <h3 style="margin-bottom: 5px;">Order #<?php echo $order['order_number']; ?></h3>
                                    <small style="color: var(--text-light);"><?php echo date('F d, Y - g:i A', strtotime($order['order_date'])); ?></small>
                                </div>
                                <div style="text-align: right;">
                                    <div style="font-size: 24px; font-weight: 700; color: var(--primary-color);"><?php echo formatPrice($order['total_amount']); ?></div>
                                    <span style="padding: 5px 10px; border-radius: 20px; font-size: 12px; background-color: <?php 
                                        echo match($order['status']) {
                                            'pending' => '#fff3cd',
                                            'confirmed' => '#d1ecf1',
                                            'preparing' => '#d4edda',
                                            'out_for_delivery' => '#cce5ff',
                                            'delivered' => '#d4edda',
                                            'cancelled' => '#f8d7da',
                                        };
                                    ?>;">
                                        <?php echo getOrderStatusText($order['status']); ?>
                                    </span>
                                </div>
                            </div>
                            
                            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-bottom: 15px;">
                                <div>
                                    <small style="color: var(--text-light);">Delivery Address</small>
                                    <div><?php echo htmlspecialchars($order['delivery_address']); ?></div>
                                </div>
                                <div>
                                    <small style="color: var(--text-light);">Phone</small>
                                    <div><?php echo htmlspecialchars($order['phone']); ?></div>
                                </div>
                                <div>
                                    <small style="color: var(--text-light);">Payment Method</small>
                                    <div><?php echo getPaymentMethodText($order['payment_method'] ?? 'cod'); ?></div>
                                </div>
                            </div>
                            
                            <!-- Order Status Progress -->
                            <div style="margin-top: 15px;">
                                <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                                    <span style="font-size: 12px; color: var(--text-light);">Order Status</span>
                                    <span style="font-size: 12px; color: var(--text-light);">Delivered</span>
                                </div>
                                <div style="height: 8px; background-color: #e9ecef; border-radius: 4px; overflow: hidden;">
                                    <div style="height: 100%; background-color: var(--primary-color); width: <?php 
                                        echo match($order['status']) {
                                            'pending' => '20%',
                                            'confirmed' => '40%',
                                            'preparing' => '60%',
                                            'out_for_delivery' => '80%',
                                            'delivered' => '100%',
                                            'cancelled' => '0%',
                                        };
                                    ?>;"></div>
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
