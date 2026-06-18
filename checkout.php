<?php
 include '../includes/config.php';
require_once 'includes/db.php';
require_once 'includes/functions.php';

// Check if user is logged in
if (!isLoggedIn()) {
    redirect('login.php');
}

// Get cart items
$cart_items = getCartItems();
$cart_total = getCartTotal();

// Check if cart is empty
if (empty($cart_items)) {
    redirect('cart.php');
}

// Get user data
$user = getUserData($_SESSION['user_id']);

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = sanitize($_POST['full_name']);
    $phone = sanitize($_POST['phone']);
    $address = sanitize($_POST['address']);
    $payment_method = sanitize($_POST['payment_method']);
    
    // Calculate total with fees
    $delivery_fee = 2.99;
    $tax = $cart_total * 0.10;
    $total_amount = $cart_total + $delivery_fee + $tax;
    
    // Generate order number
    $order_number = generateOrderNumber();
    
    try {
        // Start transaction
        $db->beginTransaction();
        
        // Insert order
        $stmt = $db->prepare("INSERT INTO orders (user_id, order_number, total_amount, status, delivery_address, phone) VALUES (?, ?, ?, 'pending', ?, ?)");
        $stmt->execute([$_SESSION['user_id'], $order_number, $total_amount, $address, $phone]);
        $order_id = $db->lastInsertId();
        
        // Insert order items
        foreach ($cart_items as $item) {
            $stmt = $db->prepare("INSERT INTO order_items (order_id, product_id, quantity, price, subtotal) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$order_id, $item['id'], $item['quantity'], $item['price'], $item['subtotal']]);
        }
        
        // Insert payment
        $stmt = $db->prepare("INSERT INTO payments (order_id, payment_method, payment_status, amount) VALUES (?, ?, 'pending', ?)");
        $stmt->execute([$order_id, $payment_method, $total_amount]);
        
        // Commit transaction
        $db->commit();
        
        // Clear cart
        clearCart();
        
        // Redirect to order confirmation
        redirect('order-confirmation.php?order_id=' . $order_id);
        
    } catch (PDOException $e) {
        $db->rollBack();
        $error = "Error processing order. Please try again.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Foodie Restaurant</title>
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

    <!-- Checkout Section -->
    <section class="section checkout-page">
        <div class="container">
            <h1 class="section-title">Checkout</h1>
            <p class="section-subtitle">Complete your order</p>

            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <div class="checkout-container">
                <!-- Checkout Form -->
                <div class="checkout-form">
                    <form method="POST" action="">
                        <h3 style="margin-bottom: 20px;">Delivery Information</h3>
                        
                        <div class="form-group">
                            <label class="form-label">Full Name *</label>
                            <input type="text" class="form-control" name="full_name" value="<?php echo htmlspecialchars($user['full_name'] ?? ''); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Phone Number *</label>
                            <input type="tel" class="form-control" name="phone" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Delivery Address *</label>
                            <textarea class="form-control" name="address" rows="4" required><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
                        </div>
                        
                        <h3 style="margin-bottom: 20px; margin-top: 30px;">Payment Method</h3>
                        
                        <div class="payment-options">
                            <label class="payment-option selected" onclick="selectPaymentOption(this)">
                                <input type="radio" name="payment_method" value="cod" checked>
                                <div class="payment-icon">💵</div>
                                <div>Cash on Delivery</div>
                            </label>
                            <label class="payment-option" onclick="selectPaymentOption(this)">
                                <input type="radio" name="payment_method" value="upi">
                                <div class="payment-icon">📱</div>
                                <div>UPI</div>
                            </label>
                            <label class="payment-option" onclick="selectPaymentOption(this)">
                                <input type="radio" name="payment_method" value="card">
                                <div class="payment-icon">💳</div>
                                <div>Card</div>
                            </label>
                        </div>
                        
                        <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 30px;">Place Order</button>
                    </form>
                </div>

                <!-- Order Summary -->
                <div class="order-summary">
                    <h3 style="margin-bottom: 20px;">Order Summary</h3>
                    
                    <?php foreach ($cart_items as $item): ?>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 15px; padding-bottom: 15px; border-bottom: 1px solid var(--border-color);">
                            <div>
                                <div style="font-weight: 600;"><?php echo $item['name']; ?></div>
                                <div style="color: var(--text-light); font-size: 14px;">Qty: <?php echo $item['quantity']; ?></div>
                            </div>
                            <div style="font-weight: 600;"><?php echo formatPrice($item['subtotal']); ?></div>
                        </div>
                    <?php endforeach; ?>
                    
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
