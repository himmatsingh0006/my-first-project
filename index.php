<?php

require_once 'includes/db.php';

if(isset($_POST['book_table'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $guests = $_POST['guests'];
    $date = $_POST['booking_date'];
    $time = $_POST['booking_time'];

    $stmt = $db->prepare("INSERT INTO reservations 
    (name, email, phone, guests, booking_date, booking_time) 
    VALUES (?, ?, ?, ?, ?, ?)");

    $stmt->execute([$name, $email, $phone, $guests, $date, $time]);

    echo "Table Booked Successfully";
}

require_once 'includes/functions.php';

// Get featured products
$featured_products = [];
if ($db) {
    try {
        $stmt = $db->prepare("SELECT * FROM products WHERE is_available = 1 ORDER BY rating DESC LIMIT 8");
        $stmt->execute();
        $featured_products = $stmt->fetchAll();
    } catch (PDOException $e) {
        $featured_products = [];
    }
}

// Get reviews
$reviews = [];
if ($db) {
    try {
        $stmt = $db->prepare("SELECT r.*, u.full_name FROM reviews r JOIN users u ON r.user_id = u.id ORDER BY r.created_at DESC LIMIT 6");
        $stmt->execute();
        $reviews = $stmt->fetchAll();
    } catch (PDOException $e) {
        $reviews = [];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Bagh Villash - Royal Taste, Timeless Experience</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Premium Loading Animation -->
    <div id="loader">
        <div class="loader-content">
            <div class="loader-logo">👑 The Bagh <br> Villash</div>
            <div class="loader-spinner"></div>
        </div>
    </div>

    <!-- Navbar -->
    <nav class="navbar" style="position: fixed !important; top: 0; left: 0; right: 0; width: 100%; z-index: 1000;">
        <div class="navbar-container">
            <a href="index.php" class="navbar-brand">
                <span class="navbar-logo">👑</span>
                <span class="navbar-text">The Bagh Villash</span>
            </a>
            <div class="navbar-toggle" onclick="toggleMobileMenu()">☰</div>
            <ul class="navbar-menu">
                <li><a href="index.php" class="navbar-link active">Home</a></li>
                <li><a href="about.php" class="navbar-link">About</a></li>
                <li><a href="menu.php" class="navbar-link">Menu</a></li>
                <li><a href="index.php#chef" class="navbar-link">Chef</a></li>
                <li><a href="gallery.php" class="navbar-link">Gallery</a></li>
                <li><a href="index.php#reservation" class="navbar-link">Reservation</a></li>
                <li><a href="index.php#testimonials" class="navbar-link">Testimonials</a></li>
                <li><a href="contact.php" class="navbar-link">Contact</a></li>
            </ul>
            <div class="navbar-actions">
                <button class="theme-toggle" onclick="toggleDarkMode()">🌙</button>
                <a href="cart.php" class="cart-icon">
                    🛒
                    <span class="cart-badge"><?php echo getCartCount(); ?></span>
                </a>
                <div class="navbar-user-menu">
                    <button class="user-menu-btn" onclick="toggleUserMenu()">👤</button>
                    <div class="user-dropdown" id="userDropdown">
                        <?php if (isLoggedIn()): ?>
                            <a href="wishlist.php" class="dropdown-link">❤️ Wishlist</a>
                            <a href="orders.php" class="dropdown-link">📋 My Orders</a>
                            <div class="dropdown-divider"></div>
                            <a href="logout.php" class="dropdown-link logout">🚪 Logout</a>
                        <?php else: ?>
                            <a href="login.php" class="dropdown-link">🔑 Login</a>
                            <a href="register.php" class="dropdown-link">✍️ Register</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero" style="background-image: url('assets/images/banners/hero-banner.jpg'); background-size: cover; background-position: center; background-repeat: no-repeat;">
        <div class="container hero-content">
            <h1 class="hero-title">Welcome to The Bagh Villash</h1>
            <p class="hero-subtitle">Royal Taste, Timeless Experience</p>
            <div class="hero-buttons">
                <a href="menu.php" class="btn btn-primary">Order Now</a>
                <a href="about.php" class="btn btn-outline" style="border-color: white; color: white;">Learn More</a>
            </div>
        </div>
    </section>

    <!-- Featured Dishes -->
    <section class="section featured-dishes">
        <div class="container">
            <h2 class="section-title">Featured Dishes</h2>
            <p class="section-subtitle">Our most popular and loved dishes</p>
            <div class="dishes-grid">
                <?php foreach ($featured_products as $product): ?>
                    <div class="dish-card" data-category="<?php echo $product['category']; ?>" data-name="<?php echo $product['name']; ?>" style="background: linear-gradient(135deg, var(--bg-white) 0%, var(--bg-light) 100%); border-radius: var(--radius-lg); overflow: hidden; box-shadow: var(--shadow-lg); border: 2px solid var(--border-color); transition: var(--transition); position: relative;">
                        <div style="position: relative; overflow: hidden; height: 250px;">
                            <img src="assets/images/food/<?php echo $product['image'] ?: 'placeholder.jpg'; ?>" alt="<?php echo $product['name']; ?>" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease;">
                            <div style="position: absolute; top: 15px; right: 15px; background: var(--primary-color); color: white; padding: 5px 15px; border-radius: 20px; font-size: 12px; font-weight: 600;"><?php echo $product['category']; ?></div>
                        </div>
                        <div class="dish-content" style="padding: 25px;">
                            <h3 class="dish-name" style="font-family: var(--font-heading); font-size: 22px; margin-bottom: 10px; color: var(--secondary-color);"><?php echo $product['name']; ?></h3>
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
            <div class="text-center mt-3">
                <a href="menu.php" class="btn btn-secondary" style="padding: 15px 40px; border-radius: 30px; background: var(--bg-gold); border: none; color: white; font-weight: 600;">View Full Menu</a>
            </div>
        </div>
    </section>

    <!-- Chef Special Section -->
    <section id="chef" class="section" style="background: linear-gradient(135deg, var(--bg-dark) 0%, var(--secondary-color) 100%); color: white;">
        <div class="container">
            <h2 class="section-title" style="color: var(--primary-color);">Chef's Special</h2>
            <p class="section-subtitle" style="color: #e8c547;">Signature dishes crafted by our master chefs</p>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 40px; margin-top: 50px;">
                <div style="background: rgba(255,255,255,0.1); border-radius: var(--radius-lg); overflow: hidden; backdrop-filter: blur(10px); border: 2px solid var(--primary-color);">
                    <div style="position: relative; overflow: hidden; height: 300px;">
                        <img src="assets/images/food/burger1.jpg" alt="Royal Burger" style="width: 100%; height: 100%; object-fit: cover;">
                        <div style="position: absolute; bottom: 0; left: 0; right: 0; background: linear-gradient(transparent, rgba(0,0,0,0.8)); padding: 20px;">
                            <span style="background: var(--accent-color); color: white; padding: 5px 15px; border-radius: 20px; font-size: 12px; font-weight: 600;">SIGNATURE</span>
                        </div>
                    </div>
                    <div style="padding: 30px;">
                        <h3 style="font-family: var(--font-heading); font-size: 28px; margin-bottom: 15px; color: var(--primary-color);">Royal Burger</h3>
                        <p style="color: #bdc3c7; line-height: 1.7; margin-bottom: 20px;">Premium wagyu beef with truffle aioli, aged cheddar, and caramelized onions on a brioche bun.</p>
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span style="font-size: 28px; font-weight: 700; color: var(--primary-color);">₹599</span>
                            <button onclick="addToCart(1)" class="btn btn-primary" style="padding: 12px 30px; border-radius: 25px; background: var(--bg-gold); border: none; color: white; font-weight: 600; cursor: pointer;">Order Now</button>
                        </div>
                    </div>
                </div>
                <div style="background: rgba(255,255,255,0.1); border-radius: var(--radius-lg); overflow: hidden; backdrop-filter: blur(10px); border: 2px solid var(--primary-color);">
                    <div style="position: relative; overflow: hidden; height: 300px;">
                        <img src="assets/images/food/pizza1.jpg" alt="Royal Pizza" style="width: 100%; height: 100%; object-fit: cover;">
                        <div style="position: absolute; bottom: 0; left: 0; right: 0; background: linear-gradient(transparent, rgba(0,0,0,0.8)); padding: 20px;">
                            <span style="background: var(--accent-color); color: white; padding: 5px 15px; border-radius: 20px; font-size: 12px; font-weight: 600;">SIGNATURE</span>
                        </div>
                    </div>
                    <div style="padding: 30px;">
                        <h3 style="font-family: var(--font-heading); font-size: 28px; margin-bottom: 15px; color: var(--primary-color);">Royal Pizza</h3>
                        <p style="color: #bdc3c7; line-height: 1.7; margin-bottom: 20px;">Wood-fired pizza with fresh mozzarella, prosciutto, arugula, and truffle oil drizzle.</p>
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span style="font-size: 28px; font-weight: 700; color: var(--primary-color);">₹799</span>
                            <button onclick="addToCart(2)" class="btn btn-primary" style="padding: 12px 30px; border-radius: 25px; background: var(--bg-gold); border: none; color: white; font-weight: 600; cursor: pointer;">Order Now</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us -->
    <section id="why-us" class="section" style="background: linear-gradient(135deg, var(--bg-light) 0%, var(--bg-white) 100%);">
        <div class="container">
            <h2 class="section-title">Why Choose Us?</h2>
            <p class="section-subtitle">Experience the royal difference</p>
            <div class="dishes-grid">
                <div class="review-card text-center" style="background: linear-gradient(135deg, var(--bg-white) 0%, var(--bg-light) 100%); border: 2px solid var(--border-color); padding: 40px 30px;">
                    <div style="font-size: 64px; margin-bottom: 20px;">�</div>
                    <h3 style="color: var(--primary-color); font-family: var(--font-heading);">Royal Heritage</h3>
                    <p style="color: var(--text-light); margin-top: 15px; line-height: 1.7;">Centuries of culinary tradition passed down through generations of master chefs</p>
                </div>
                <div class="review-card text-center" style="background: linear-gradient(135deg, var(--bg-white) 0%, var(--bg-light) 100%); border: 2px solid var(--border-color); padding: 40px 30px;">
                    <div style="font-size: 64px; margin-bottom: 20px;">🥗</div>
                    <h3 style="color: var(--primary-color); font-family: var(--font-heading);">Fresh Ingredients</h3>
                    <p style="color: var(--text-light); margin-top: 15px; line-height: 1.7;">Hand-picked premium ingredients sourced from the finest suppliers</p>
                </div>
                <div class="review-card text-center" style="background: linear-gradient(135deg, var(--bg-white) 0%, var(--bg-light) 100%); border: 2px solid var(--border-color); padding: 40px 30px;">
                    <div style="font-size: 64px; margin-bottom: 20px;">👨‍🍳</div>
                    <h3 style="color: var(--primary-color); font-family: var(--font-heading);">Master Chefs</h3>
                    <p style="color: var(--text-light); margin-top: 15px; line-height: 1.7;">Award-winning chefs with decades of experience in royal Indian cuisine</p>
                </div>
                <div class="review-card text-center" style="background: linear-gradient(135deg, var(--bg-white) 0%, var(--bg-light) 100%); border: 2px solid var(--border-color); padding: 40px 30px;">
                    <div style="font-size: 64px; margin-bottom: 20px;">🏆</div>
                    <h3 style="color: var(--primary-color); font-family: var(--font-heading);">Award Winning</h3>
                    <p style="color: var(--text-light); margin-top: 15px; line-height: 1.7;">Recognized for excellence in food quality and service</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistics Section -->
    <section id="stats" class="section" style="background: var(--bg-gold); color: white;">
        <div class="container">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 40px; text-align: center;">
                <div>
                    <div style="font-size: 64px; font-weight: 700; font-family: var(--font-heading); margin-bottom: 10px;">15+</div>
                    <div style="font-size: 18px; opacity: 0.9;">Years Experience</div>
                </div>
                <div>
                    <div style="font-size: 64px; font-weight: 700; font-family: var(--font-heading); margin-bottom: 10px;">50K+</div>
                    <div style="font-size: 18px; opacity: 0.9;">Happy Customers</div>
                </div>
                <div>
                    <div style="font-size: 64px; font-weight: 700; font-family: var(--font-heading); margin-bottom: 10px;">100+</div>
                    <div style="font-size: 18px; opacity: 0.9;">Signature Dishes</div>
                </div>
                <div>
                    <div style="font-size: 64px; font-weight: 700; font-family: var(--font-heading); margin-bottom: 10px;">25+</div>
                    <div style="font-size: 18px; opacity: 0.9;">Awards Won</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Customer Reviews -->
    <section id="testimonials" class="section reviews" style="background: linear-gradient(135deg, var(--bg-light) 0%, var(--bg-white) 100%);">
        <div class="container">
            <h2 class="section-title">Customer Reviews</h2>
            <p class="section-subtitle">What our valued guests say about us</p>
            <div class="reviews-grid">
                <?php 
                $sample_reviews = [
                    ['name' => 'John Smith', 'rating' => 5, 'comment' => 'Absolutely amazing experience! The food was exquisite and the service was impeccable. Will definitely return!', 'avatar' => 'https://i.pravatar.cc/150?img=1'],
                    ['name' => 'Sarah Johnson', 'rating' => 5, 'comment' => 'The royal ambiance and gourmet dishes exceeded all expectations. A true dining masterpiece!', 'avatar' => 'https://i.pravatar.cc/150?img=5'],
                    ['name' => 'Michael Brown', 'rating' => 4, 'comment' => 'Fantastic atmosphere and delicious food. The chef\'s special is a must-try!', 'avatar' => 'https://i.pravatar.cc/150?img=3'],
                    ['name' => 'Emily Davis', 'rating' => 5, 'comment' => 'Perfect for special occasions. The attention to detail and quality of service is outstanding.', 'avatar' => 'https://i.pravatar.cc/150?img=9'],
                    ['name' => 'David Wilson', 'rating' => 5, 'comment' => 'Best restaurant in town! The royal theme and premium quality make it truly special.', 'avatar' => 'https://i.pravatar.cc/150?img=12'],
                    ['name' => 'Lisa Anderson', 'rating' => 4, 'comment' => 'Wonderful dining experience with elegant decor and mouth-watering dishes. Highly recommended!', 'avatar' => 'https://i.pravatar.cc/150?img=16']
                ];
                foreach ($sample_reviews as $review): 
                ?>
                    <div class="review-card" style="background: linear-gradient(135deg, var(--bg-white) 0%, var(--bg-light) 100%); border: 2px solid var(--border-color); padding: 30px; border-radius: var(--radius-lg);">
                        <div class="review-header" style="display: flex; align-items: center; margin-bottom: 20px;">
                            <img src="<?php echo $review['avatar']; ?>" alt="<?php echo $review['name']; ?>" class="review-avatar" style="width: 60px; height: 60px; border-radius: 50%; object-fit: cover; margin-right: 15px; border: 3px solid var(--primary-color);">
                            <div>
                                <div class="review-name" style="font-weight: 600; font-size: 18px; color: var(--secondary-color);"><?php echo $review['name']; ?></div>
                                <div class="review-rating" style="color: #f39c12; font-size: 18px;"><?php echo str_repeat('⭐', $review['rating']); ?></div>
                            </div>
                        </div>
                        <p class="review-text" style="color: var(--text-light); line-height: 1.7; font-style: italic;">"<?php echo $review['comment']; ?>"</p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Reservation Section -->
     <section id="reservation" class="section" style="background: linear-gradient(135deg, var(--bg-dark) 0%, var(--secondary-color) 100%); color: white;">
        <div class="container"> 
            <h2 class="section-title" style="color: var(--primary-color);">Make a Reservation</h2> 
         <p class="section-subtitle" style="color: #e8c547;">Book your royal dining experience</p>
         <div style="max-width: 600px; margin: 0 auto; background: rgba(255,255,255,0.1); padding: 50px; border-radius: var(--radius-lg); backdrop-filter: blur(10px); border: 2px solid var(--primary-color);">

    <form method="POST" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px;">

    <input type="text" name="name" placeholder="Your Name"
    style="padding: 15px; border-radius: 10px; border: 2px solid var(--border-color); background: rgba(255,255,255,0.9); color: var(--text-color); font-size: 16px; grid-column: span 2;">

    <input type="email" name="email" placeholder="Your Email"
    style="padding: 15px; border-radius: 10px; border: 2px solid var(--border-color); background: rgba(255,255,255,0.9); color: var(--text-color); font-size: 16px; grid-column: span 2;">

    <input type="tel" name="phone" placeholder="Phone Number"
    style="padding: 15px; border-radius: 10px; border: 2px solid var(--border-color); background: rgba(255,255,255,0.9); color: var(--text-color); font-size: 16px;">

    <input type="number" name="guests" placeholder="Number of Guests"
    style="padding: 15px; border-radius: 10px; border: 2px solid var(--border-color); background: rgba(255,255,255,0.9); color: var(--text-color); font-size: 16px;">

    <input type="date" name="booking_date"
    style="padding: 15px; border-radius: 10px; border: 2px solid var(--border-color); background: rgba(255,255,255,0.9); color: var(--text-color); font-size: 16px;">

    <input type="time" name="booking_time"
    style="padding: 15px; border-radius: 10px; border: 2px solid var(--border-color); background: rgba(255,255,255,0.9); color: var(--text-color); font-size: 16px;">

    <button type="submit" name="book_table"
    style="grid-column: span 2; padding: 18px; border-radius: 30px; background: var(--bg-gold); border: none; color: white; font-size: 18px; font-weight: 700; cursor: pointer; transition: var(--transition);">
        Book Table
    </button>

</form>
        </div>
        </div>
</section>

    <!-- Gallery Section -->
    <section id="gallery" class="section gallery-section">
        <div class="container">
            <h2 class="section-title">Our Royal Gallery</h2>
            <p class="section-subtitle">Experience the luxury and elegance of The Bagh Villash</p>
            <div class="gallery-grid">
                <div class="gallery-item" data-category="food">
                    <div class="gallery-image-wrapper">
                        <img src="assets/images/food/burger1.jpg" alt="Gourmet Burger" class="gallery-image" onerror="this.src='https://via.placeholder.com/600x450/c9a227/ffffff?text=Gourmet+Burger'">
                        <div class="gallery-overlay">
                            <div class="gallery-content">
                                <h3 class="gallery-title">Gourmet Burger</h3>
                                <p class="gallery-category">Signature Dish</p>
                                <span class="gallery-icon">🍔</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="gallery-item" data-category="interior">
                    <div class="gallery-image-wrapper">
                        <img src="assets/images/food/pizza1.jpg" alt="Royal Interior" class="gallery-image" onerror="this.src='https://via.placeholder.com/600x450/8b0000/ffffff?text=Royal+Interior'">
                        <div class="gallery-overlay">
                            <div class="gallery-content">
                                <h3 class="gallery-title">Royal Interior</h3>
                                <p class="gallery-category">Dining Hall</p>
                                <span class="gallery-icon">🏛️</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="gallery-item" data-category="chef">
                    <div class="gallery-image-wrapper">
                        <img src="assets/images/food/dessert1.jpg" alt="Chef's Special" class="gallery-image" onerror="this.src='https://via.placeholder.com/600x450/c9a227/ffffff?text=Chef%27s+Special'">
                        <div class="gallery-overlay">
                            <div class="gallery-content">
                                <h3 class="gallery-title">Chef's Special</h3>
                                <p class="gallery-category">Culinary Art</p>
                                <span class="gallery-icon">👨‍🍳</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="gallery-item" data-category="food">
                    <div class="gallery-image-wrapper">
                        <img src="assets/images/food/drink1.jpg" alt="Premium Drinks" class="gallery-image" onerror="this.src='https://via.placeholder.com/600x450/8b0000/ffffff?text=Premium+Drinks'">
                        <div class="gallery-overlay">
                            <div class="gallery-content">
                                <h3 class="gallery-title">Premium Drinks</h3>
                                <p class="gallery-category">Beverages</p>
                                <span class="gallery-icon">🍷</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="gallery-item" data-category="dining">
                    <div class="gallery-image-wrapper">
                        <img src="assets/images/food/burger2.jpg" alt="Dining Experience" class="gallery-image" onerror="this.src='https://via.placeholder.com/600x450/c9a227/ffffff?text=Dining+Experience'">
                        <div class="gallery-overlay">
                            <div class="gallery-content">
                                <h3 class="gallery-title">Dining Experience</h3>
                                <p class="gallery-category">Royal Service</p>
                                <span class="gallery-icon">🍽️</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="gallery-item" data-category="food">
                    <div class="gallery-image-wrapper">
                        <img src="assets/images/food/pizza2.jpg" alt="Artisan Pizza" class="gallery-image" onerror="this.src='https://via.placeholder.com/600x450/8b0000/ffffff?text=Artisan+Pizza'">
                        <div class="gallery-overlay">
                            <div class="gallery-content">
                                <h3 class="gallery-title">Artisan Pizza</h3>
                                <p class="gallery-category">Italian Cuisine</p>
                                <span class="gallery-icon">🍕</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="gallery-item" data-category="chef">
                    <div class="gallery-image-wrapper">
                        <img src="assets/images/food/dessert2.jpg" alt="Pastry Art" class="gallery-image" onerror="this.src='https://via.placeholder.com/600x450/c9a227/ffffff?text=Pastry+Art'">
                        <div class="gallery-overlay">
                            <div class="gallery-content">
                                <h3 class="gallery-title">Pastry Art</h3>
                                <p class="gallery-category">Sweet Delights</p>
                                <span class="gallery-icon">🧁</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="gallery-item" data-category="interior">
                    <div class="gallery-image-wrapper">
                        <img src="assets/images/food/drinks2.jpg" alt="Lounge Area" class="gallery-image" onerror="this.src='https://via.placeholder.com/600x450/8b0000/ffffff?text=Lounge+Area'">
                        <div class="gallery-overlay">
                            <div class="gallery-content">
                                <h3 class="gallery-title">Lounge Area</h3>
                                <p class="gallery-category">Relaxation</p>
                                <span class="gallery-icon">🛋️</span>
                            </div>
                        </div>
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
                <div class="footer-section">
                    <h3>Newsletter</h3>
                    <p style="color: #bdc3c7; line-height: 1.6; margin-bottom: 20px;">Subscribe for exclusive offers and royal updates</p>
                    <div style="display: flex; gap: 10px;">
                        <input type="email" placeholder="Your email" style="flex: 1; padding: 12px 20px; border-radius: 25px; border: 2px solid var(--border-color); background: rgba(255,255,255,0.1); color: white;">
                        <button style="padding: 12px 25px; border-radius: 25px; background: var(--bg-gold); border: none; color: white; font-weight: 600; cursor: pointer; transition: var(--transition);">Subscribe</button>
                    </div>
                </div>
            </div>
            <div class="footer-bottom" style="border-top: 1px solid rgba(201, 162, 39, 0.3); padding-top: 30px; text-align: center;">
                <p style="color: #bdc3c7;">&copy; 2024 The Bagh Villash. All rights reserved. | Crafted with 👑 for Royalty</p>
            </div>
        </div>
    </footer>

    <!-- Floating WhatsApp Button -->
    <a href="https://wa.me/1234567890" target="_blank" style="position: fixed; bottom: 30px; right: 30px; width: 60px; height: 60px; background: #25D366; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 30px; box-shadow: 0 4px 20px rgba(37, 211, 102, 0.4); z-index: 1000; transition: var(--transition); text-decoration: none;">💬</a>

    <!-- Floating Reservation Button -->
    <a href="#reservation" style="position: fixed; bottom: 30px; right: 100px; padding: 15px 25px; background: var(--bg-gold); border-radius: 30px; color: white; font-weight: 600; box-shadow: 0 4px 20px rgba(201, 162, 39, 0.4); z-index: 1000; transition: var(--transition); text-decoration: none;">📅 Book Table</a>

    <script src="assets/js/main.js"></script>
    <script>
        // Hide loading animation immediately
        document.getElementById('loader').style.display = 'none';
        
        // Initialize AOS
        if (typeof AOS !== 'undefined') {
            AOS.init({
                duration: 800,
                easing: 'ease-in-out',
                once: true,
                offset: 100
            });
        }
    </script>
</body>
</html>
