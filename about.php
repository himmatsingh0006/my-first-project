<?php
 
require_once 'includes/db.php';
require_once 'includes/functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - The Bagh Villash</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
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
                <li><a href="about.php" class="navbar-link active">About</a></li>
                <li><a href="menu.php" class="navbar-link">Menu</a></li>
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

    <!-- About Section -->
    <section class="section" style="background: linear-gradient(135deg, var(--bg-light) 0%, var(--bg-white) 100%);">
        <div class="container">
            <h1 class="section-title">About Us</h1>
            <p class="section-subtitle">Experience Royal Hospitality & Authentic Taste</p>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 40px; margin-bottom: 60px;">
                <div style="background: linear-gradient(135deg, var(--bg-white) 0%, var(--bg-light) 100%); border-radius: var(--radius-lg); padding: 50px; box-shadow: var(--shadow-lg); border: 2px solid var(--border-color);">
                    <div style="font-size: 64px; margin-bottom: 20px;">👑</div>
                    <h2 style="margin-bottom: 20px; color: var(--primary-color); font-family: var(--font-heading);">Royal Heritage</h2>
                    <p style="color: var(--text-light); line-height: 1.8;">
                        The Bagh Villash carries forward the legacy of royal Indian cuisine, where every dish tells a story of centuries-old culinary traditions passed down through generations of master chefs.
                    </p>
                </div>
                <div style="background: linear-gradient(135deg, var(--bg-white) 0%, var(--bg-light) 100%); border-radius: var(--radius-lg); padding: 50px; box-shadow: var(--shadow-lg); border: 2px solid var(--border-color);">
                    <div style="font-size: 64px; margin-bottom: 20px;">🍽️</div>
                    <h2 style="margin-bottom: 20px; color: var(--primary-color); font-family: var(--font-heading);">Premium Dining</h2>
                    <p style="color: var(--text-light); line-height: 1.8;">
                        Experience fine dining at its finest with our carefully curated menu featuring authentic Indian delicacies prepared with the finest ingredients and traditional cooking techniques.
                    </p>
                </div>
                <div style="background: linear-gradient(135deg, var(--bg-white) 0%, var(--bg-light) 100%); border-radius: var(--radius-lg); padding: 50px; box-shadow: var(--shadow-lg); border: 2px solid var(--border-color);">
                    <div style="font-size: 64px; margin-bottom: 20px;">🏰</div>
                    <h2 style="margin-bottom: 20px; color: var(--primary-color); font-family: var(--font-heading);">Palace Ambiance</h2>
                    <p style="color: var(--text-light); line-height: 1.8;">
                        Step into a world of elegance and luxury with our palace-inspired interiors, designed to transport you to the royal courts of ancient India.
                    </p>
                </div>
            </div>

            <div style="background: var(--bg-gold); border-radius: var(--radius-lg); padding: 60px; box-shadow: var(--shadow-lg); margin-bottom: 60px; text-align: center; color: white;">
                <h2 style="margin-bottom: 20px; font-family: var(--font-heading); font-size: 42px;">Our Story</h2>
                <p style="font-size: 18px; line-height: 1.9; max-width: 900px; margin: 0 auto;">
                    Founded with a vision to bring the authentic taste of royal Indian cuisine to discerning food lovers, The Bagh Villash has become synonymous with excellence in fine dining. Our journey began with a passion for preserving traditional recipes while embracing modern culinary innovations. Today, we stand as a testament to the rich culinary heritage of India, offering an unforgettable dining experience that combines tradition, elegance, and exceptional service.
                </p>
            </div>

            <div class="dishes-grid">
                <div class="review-card text-center" style="background: linear-gradient(135deg, var(--bg-white) 0%, var(--bg-light) 100%); border: 2px solid var(--border-color);">
                    <div style="font-size: 56px; margin-bottom: 20px;">🎯</div>
                    <h3 style="color: var(--primary-color);">Our Mission</h3>
                    <p style="color: var(--text-light); margin-top: 15px; line-height: 1.7;">To deliver an extraordinary culinary experience that celebrates the rich heritage of Indian cuisine while exceeding expectations in quality, service, and hospitality.</p>
                </div>
                <div class="review-card text-center" style="background: linear-gradient(135deg, var(--bg-white) 0%, var(--bg-light) 100%); border: 2px solid var(--border-color);">
                    <div style="font-size: 56px; margin-bottom: 20px;">👁️</div>
                    <h3 style="color: var(--primary-color);">Our Vision</h3>
                    <p style="color: var(--text-light); margin-top: 15px; line-height: 1.7;">To be recognized as India's premier fine dining destination, setting the standard for authentic Indian cuisine with royal hospitality and world-class service.</p>
                </div>
                <div class="review-card text-center" style="background: linear-gradient(135deg, var(--bg-white) 0%, var(--bg-light) 100%); border: 2px solid var(--border-color);">
                    <div style="font-size: 56px; margin-bottom: 20px;">💎</div>
                    <h3 style="color: var(--primary-color);">Our Values</h3>
                    <p style="color: var(--text-light); margin-top: 15px; line-height: 1.7;">Excellence in every dish, authenticity in every recipe, warmth in every welcome, and commitment to preserving the royal traditions of Indian hospitality.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="section" style="background-color: var(--bg-white);">
        <div class="container">
            <h2 class="section-title">Meet Our Team</h2>
            <p class="section-subtitle">The passionate people behind your favorite dishes</p>

            <div class="dishes-grid">
                <div class="review-card text-center">
                    <div style="width: 100px; height: 100px; border-radius: 50%; background-color: var(--primary-color); color: white; display: flex; align-items: center; justify-content: center; font-size: 36px; margin: 0 auto 20px;">JC</div>
                    <h3>John Chef</h3>
                    <p style="color: var(--primary-color); font-weight: 600;">Head Chef</p>
                    <p style="color: var(--text-light); margin-top: 10px;">15 years of culinary excellence</p>
                </div>
                <div class="review-card text-center">
                    <div style="width: 100px; height: 100px; border-radius: 50%; background-color: var(--accent-color); color: white; display: flex; align-items: center; justify-content: center; font-size: 36px; margin: 0 auto 20px;">SM</div>
                    <h3>Sarah Manager</h3>
                    <p style="color: var(--primary-color); font-weight: 600;">Operations Manager</p>
                    <p style="color: var(--text-light); margin-top: 10px;">Ensuring smooth operations daily</p>
                </div>
                <div class="review-card text-center">
                    <div style="width: 100px; height: 100px; border-radius: 50%; background-color: var(--secondary-color); color: white; display: flex; align-items: center; justify-content: center; font-size: 36px; margin: 0 auto 20px;">MD</div>
                    <h3>Mike Delivery</h3>
                    <p style="color: var(--primary-color); font-weight: 600;">Delivery Lead</p>
                    <p style="color: var(--text-light); margin-top: 10px;">Fast and reliable service</p>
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
