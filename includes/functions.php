<?php
// Common Helper Functions

// Sanitize input
function sanitize($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Check if admin is logged in
function isAdminLoggedIn() {
    return isset($_SESSION['admin_id']);
}

// Redirect function
function redirect($url) {
    header("Location: $url");
    exit();
}

// Get user data
function getUserData($user_id) {
    global $db;
    $stmt = $db->prepare("SELECT id, full_name, email, phone, address FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    return $stmt->fetch();
}

// Format price
function formatPrice($price) {
    return '$' . number_format($price, 2);
}

// Generate order number
function generateOrderNumber() {
    return 'ORD' . time() . rand(1000, 9999);
}

// Get cart count
function getCartCount() {
    return isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;
}

// Get cart total
function getCartTotal() {
    global $db;
    $total = 0;
    
    if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $product_id => $quantity) {
            $stmt = $db->prepare("SELECT price FROM products WHERE id = ? AND is_available = 1");
            $stmt->execute([$product_id]);
            $product = $stmt->fetch();
            if ($product) {
                $total += $product['price'] * $quantity;
            }
        }
    }
    
    return $total;
}

// Add to cart
function addToCart($product_id, $quantity = 1) {
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id] += $quantity;
    } else {
        $_SESSION['cart'][$product_id] = $quantity;
    }
    
    return true;
}

// Update cart quantity
function updateCart($product_id, $quantity) {
    if (isset($_SESSION['cart'][$product_id])) {
        if ($quantity <= 0) {
            unset($_SESSION['cart'][$product_id]);
        } else {
            $_SESSION['cart'][$product_id] = $quantity;
        }
        return true;
    }
    return false;
}

// Remove from cart
function removeFromCart($product_id) {
    if (isset($_SESSION['cart'][$product_id])) {
        unset($_SESSION['cart'][$product_id]);
        return true;
    }
    return false;
}

// Clear cart
function clearCart() {
    $_SESSION['cart'] = [];
}

// Get cart items
function getCartItems() {
    global $db;
    $items = [];
    
    if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
        $placeholders = str_repeat('?,', count($_SESSION['cart']) - 1) . '?';
        $stmt = $db->prepare("SELECT id, name, price, image, category FROM products WHERE id IN ($placeholders) AND is_available = 1");
        $stmt->execute(array_keys($_SESSION['cart']));
        $products = $stmt->fetchAll();
        
        foreach ($products as $product) {
            $items[] = [
                'id' => $product['id'],
                'name' => $product['name'],
                'price' => $product['price'],
                'image' => $product['image'],
                'category' => $product['category'],
                'quantity' => $_SESSION['cart'][$product['id']],
                'subtotal' => $product['price'] * $_SESSION['cart'][$product['id']]
            ];
        }
    }
    
    return $items;
}

// Add to wishlist
function addToWishlist($user_id, $product_id) {
    global $db;
    try {
        $stmt = $db->prepare("INSERT INTO wishlist (user_id, product_id) VALUES (?, ?)");
        $stmt->execute([$user_id, $product_id]);
        return true;
    } catch (PDOException $e) {
        return false;
    }
}

// Remove from wishlist
function removeFromWishlist($user_id, $product_id) {
    global $db;
    $stmt = $db->prepare("DELETE FROM wishlist WHERE user_id = ? AND product_id = ?");
    $stmt->execute([$user_id, $product_id]);
    return $stmt->rowCount() > 0;
}

// Get wishlist items
function getWishlistItems($user_id) {
    global $db;
    $stmt = $db->prepare("SELECT p.* FROM products p JOIN wishlist w ON p.id = w.product_id WHERE w.user_id = ? AND p.is_available = 1");
    $stmt->execute([$user_id]);
    return $stmt->fetchAll();
}

// Check if in wishlist
function isInWishlist($user_id, $product_id) {
    global $db;
    $stmt = $db->prepare("SELECT id FROM wishlist WHERE user_id = ? AND product_id = ?");
    $stmt->execute([$user_id, $product_id]);
    return $stmt->fetch() !== false;
}

// Get order status text
function getOrderStatusText($status) {
    $statuses = [
        'pending' => 'Pending',
        'confirmed' => 'Confirmed',
        'preparing' => 'Preparing',
        'out_for_delivery' => 'Out for Delivery',
        'delivered' => 'Delivered',
        'cancelled' => 'Cancelled'
    ];
    return $statuses[$status] ?? $status;
}

// Get payment method text
function getPaymentMethodText($method) {
    $methods = [
        'cod' => 'Cash on Delivery',
        'upi' => 'UPI',
        'card' => 'Credit/Debit Card'
    ];
    return $methods[$method] ?? $method;
}

// Send email notification (placeholder)
function sendEmail($to, $subject, $message) {
    // Implement email sending logic
    // For now, just return true
    return true;
}

// Flash message
function setFlashMessage($type, $message) {
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message
    ];
}

// Get flash message
function getFlashMessage() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

// Display flash message
function displayFlashMessage() {
    $flash = getFlashMessage();
    if ($flash) {
        $class = $flash['type'] === 'success' ? 'alert-success' : 'alert-danger';
        echo "<div class='alert $class alert-dismissible fade show' role='alert'>";
        echo $flash['message'];
        echo "<button type='button' class='btn-close' data-bs-dismiss='alert'></button>";
        echo "</div>";
    }
}
?>
