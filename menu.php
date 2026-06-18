<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';

// Get all products
$category = isset($_GET['category']) ? $_GET['category'] : 'all';
$search = isset($_GET['search']) ? $_GET['search'] : '';

$query = "SELECT * FROM products WHERE is_available = 1";
$params = [];

if ($category !== 'all') {
    $query .= " AND category = ?";
    $params[] = $category;
}

if ($search) {
    $query .= " AND (name LIKE ? OR description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$query .= " ORDER BY name ASC";

$stmt = $db->prepare($query);
$stmt->execute($params);
$products = $stmt->fetchAll();

// Get categories
$stmt = $db->prepare("SELECT DISTINCT category FROM products WHERE is_available = 1 ORDER BY category");
$stmt->execute();
$categories = $stmt->fetchAll(PDO::FETCH_COLUMN);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu - The Bagh Villash</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar" style="position: fixed !important; top: 0; left: 0; right: 0; width: 100%; z-index: 1000;">
        <div class="container navbar-container">
            <a href="index.php" class="navbar-brand">
                👑 The Bagh<span>Villash</span>
            </a>
            <div class="navbar-toggle" onclick="toggleMobileMenu()">☰</div>
            <ul class="navbar-menu">
                <li><a href="index.php" class="navbar-link">Home</a></li>
                <li><a href="about.php" class="navbar-link">About</a></li>
                <li><a href="menu.php" class="navbar-link active">Menu</a></li>
                <li><a href="gallery.php" class="navbar-link">Gallery</a></li>
                <li><a href="index.php#reservation" class="navbar-link">Reservation</a></li>
                <li><a href="index.php#chef" class="navbar-link">Chef</a></li>
                <li><a href="index.php#testimonials" class="navbar-link">Testimonials</a></li>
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

    <!-- Menu Section -->
    <section class="section" style="background: linear-gradient(135deg, var(--bg-light) 0%, var(--bg-white) 100%);">
        <div class="container">
            <h1 class="section-title">Our Royal Menu</h1>
            <p class="section-subtitle">Experience Authentic Indian Cuisine Fit for Royalty</p>

            <!-- Search Bar -->
            <div class="search-bar" style="max-width: 600px; margin: 0 auto 40px;">
                <input type="text" class="search-input" placeholder="Search for royal delicacies..." value="<?php echo htmlspecialchars($search); ?>" onkeyup="searchMenu(this.value)" style="padding: 15px 25px; font-size: 16px; border-radius: 30px; border: 2px solid var(--border-color);">
            </div>

            <!-- Category Filters -->
            <div class="menu-filters" style="display: flex; flex-wrap: wrap; gap: 15px; justify-content: center; margin-bottom: 50px;">
                <button class="filter-btn <?php echo $category === 'all' ? 'active' : ''; ?>" onclick="filterMenu('all')" style="padding: 12px 30px; border-radius: 30px; border: 2px solid var(--border-color); background: var(--bg-white); color: var(--text-color); cursor: pointer; transition: var(--transition); font-weight: 500;">All Dishes</button>
                <?php foreach ($categories as $cat): ?>
                    <button class="filter-btn <?php echo $category === $cat ? 'active' : ''; ?>" onclick="filterMenu('<?php echo $cat; ?>')" style="padding: 12px 30px; border-radius: 30px; border: 2px solid var(--border-color); background: var(--bg-white); color: var(--text-color); cursor: pointer; transition: var(--transition); font-weight: 500;"><?php echo ucfirst($cat); ?></button>
                <?php endforeach; ?>
            </div>

            <!-- Products Grid -->
            <div class="dishes-grid">
                <?php foreach ($products as $product): ?>
                    <div class="dish-card" data-category="<?php echo $product['category']; ?>" data-name="<?php echo $product['name']; ?>" style="background: linear-gradient(135deg, var(--bg-white) 0%, var(--bg-light) 100%); border-radius: var(--radius-lg); overflow: hidden; box-shadow: var(--shadow-lg); border: 2px solid var(--border-color); transition: var(--transition); position: relative;">
                        <div style="position: relative; overflow: hidden; height: 250px;">
                            <img src="assets/images/food/<?php echo $product['image'] ?: 'placeholder.jpg'; ?>" alt="<?php echo $product['name']; ?>" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease;">
                            <div style="position: absolute; top: 15px; right: 15px; background: var(--primary-color); color: white; padding: 5px 15px; border-radius: 20px; font-size: 12px; font-weight: 600;"><?php echo $product['category']; ?></div>
                        </div>
                        <div class="dish-content" style="padding: 25px;">
                            <h3 class="dish-name" style="font-family: var(--font-heading); font-size: 22px; margin-bottom: 10px; color: var(--secondary-color);"><?php echo $product['name']; ?></h3>
                            <p style="color: var(--text-light); font-size: 14px; margin-bottom: 15px; line-height: 1.6;"><?php echo substr($product['description'], 0, 100); ?>...</p>
                            <div class="dish-rating" style="margin-bottom: 15px; color: #f39c12; font-size: 18px;">
                                <?php echo str_repeat('⭐', round($product['rating'])); ?>
                                <span style="color: var(--text-light); font-size: 14px;">(<?php echo $product['rating']; ?>)</span>
                            </div>
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                                <div class="dish-price" style="font-size: 24px; font-weight: 700; color: var(--primary-color);"><?php echo formatPrice($product['price']); ?></div>
                            </div>
                            <div class="dish-actions" style="display: flex; gap: 10px;">
                                <button onclick="addToCart(<?php echo $product['id']; ?>)" class="btn btn-primary btn-sm" style="flex: 1; padding: 12px; border-radius: 25px; background: var(--bg-gold); border: none; color: white; font-weight: 600; cursor: pointer; transition: var(--transition);">Add to Cart</button>
                                <?php if (isLoggedIn()): ?>
                                    <button onclick="addToWishlist(<?php echo $product['id']; ?>)" class="btn btn-outline btn-sm" style="padding: 12px 15px; border-radius: 25px; border: 2px solid var(--accent-color); background: transparent; color: var(--accent-color); cursor: pointer; transition: var(--transition);">❤️</button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php if (empty($products)): ?>
                <div class="text-center" style="padding: 50px;">
                    <p style="font-size: 18px; color: var(--text-light);">No royal delicacies found matching your criteria.</p>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>The Bagh Villash</h3>
                    <p style="color: #bdc3c7; line-height: 1.8;">Royal Taste, Timeless Experience. Premium palace dining at its finest.</p>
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
                        <a href="#">📍 123 ranthombhar road,the bagh villash</a>
                        <a href="#">📞 +1 234 567 890</a>
                        <a href="#">✉️ bagh@bagh.com</a>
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
                <p>&copy; 2024 The Bagh Villash. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="assets/js/main.js"></script>
    <script>
        // Initialize AOS
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true,
            offset: 100
        });
    </script>
</body>
</html>
