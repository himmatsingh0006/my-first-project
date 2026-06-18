<?php
 
require_once 'includes/db.php';
require_once 'includes/functions.php';

$cart_items = getCartItems();
$cart_total = getCartTotal();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart - Foodie Restaurant</title>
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
                <?php if (isLoggedIn()): ?>
                    <li><a href="wishlist.php" class="navbar-link">Wishlist</a></li>
                    <li><a href="orders.php" class="navbar-link">My Orders</a></li>
                    <li><a href="logout.php" class="navbar-link">Logout</a></li>
                <?php else: ?>
                    <li><a href="login.php" class="navbar-link">Login</a></li>
                    <li><a href="register.php" class="navbar-link">Register</a></li>
                <?php endif; ?>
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

    <!-- Cart Section -->
    <section class="section cart-page">
        <div class="container">
            <h1 class="section-title">Your Cart</h1>
            <p class="section-subtitle">Review your items before checkout</p>

            <?php if (empty($cart_items)): ?>
                <div class="text-center" style="padding: 50px;">
                    <div style="font-size: 64px; margin-bottom: 20px;">🛒</div>
                    <h3 style="margin-bottom: 20px;">Your cart is empty</h3>
                    <a href="menu.php" class="btn btn-primary">Browse Menu</a>
                </div>
            <?php else: ?>
                <div class="cart-container">
                    <!-- Cart Items -->
                    <div class="cart-items">
                        <?php foreach ($cart_items as $item): ?>
                            <div class="cart-item">
                                <img src="assets/images/food/<?php echo $item['image'] ?: 'placeholder.jpg'; ?>" alt="<?php echo $item['name']; ?>" class="cart-item-image">
                                <div class="cart-item-details">
                                    <h3 class="cart-item-name"><?php echo $item['name']; ?></h3>
                                    <p class="cart-item-price"><?php echo formatPrice($item['price']); ?></p>
                                    <div class="cart-item-quantity">
                                        <button class="quantity-btn" onclick="updateCartQuantity(<?php echo $item['id']; ?>, <?php echo $item['quantity'] - 1; ?>)">-</button>
                                        <span><?php echo $item['quantity']; ?></span>
                                        <button class="quantity-btn" onclick="updateCartQuantity(<?php echo $item['id']; ?>, <?php echo $item['quantity'] + 1; ?>)">+</button>
                                    </div>
                                </div>
                                <div style="text-align: right;">
                                    <p style="font-weight: 700; font-size: 18px; margin-bottom: 10px;"><?php echo formatPrice($item['subtotal']); ?></p>
                                    <button onclick="removeFromCart(<?php echo $item['id']; ?>)" style="background: none; border: none; color: #dc3545; cursor: pointer; font-size: 14px;">Remove</button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Cart Summary -->
                    <div class="cart-summary">
                        <h3 style="margin-bottom: 20px;">Order Summary</h3>
                        <div class="summary-row">
                            <span>Subtotal</span>
                            <span><?php echo formatPrice($cart_total); ?></span>
                        </div>
                        <div class="summary-row">
                            <span>Delivery Fee</span>
                            <span><?php echo formatPrice(2.99); ?></span>
                        </div>
                        <div class="summary-row">
                            <span>Tax (10%)</span>
                            <span><?php echo formatPrice($cart_total * 0.10); ?></span>
                        </div>
                        <div class="summary-row summary-total">
                            <span>Total</span>
                            <span><?php echo formatPrice($cart_total + 2.99 + ($cart_total * 0.10)); ?></span>
                        </div>
                        <?php if (isLoggedIn()): ?>
                            <a href="checkout.php" class="btn btn-primary" style="width: 100%; margin-top: 20px;">Proceed to Checkout</a>
                        <?php else: ?>
                            <a href="login.php" class="btn btn-primary" style="width: 100%; margin-top: 20px;">Login to Checkout</a>
                        <?php endif; ?>
                        <a href="menu.php" class="btn btn-outline" style="width: 100%; margin-top: 10px;">Continue Shopping</a>
                    </div>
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
