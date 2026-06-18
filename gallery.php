<?php

require_once 'includes/db.php';
require_once 'includes/functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery - The Bagh Villash</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
</head>
<body>
    <!-- Premium Loading Animation -->
    <div id="loader">
        <div class="loader-content">
            <div class="loader-logo">👑 The Bagh Villash</div>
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
                <li><a href="index.php" class="navbar-link">Home</a></li>
                <li><a href="about.php" class="navbar-link">About</a></li>
                <li><a href="menu.php" class="navbar-link">Menu</a></li>
                <li><a href="index.php#chef" class="navbar-link">Chef</a></li>
                <li><a href="gallery.php" class="navbar-link active">Gallery</a></li>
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
                            <a href="orders.php" class="dropdown-link">📦 My Orders</a>
                            <a href="logout.php" class="dropdown-link">🚪 Logout</a>
                        <?php else: ?>
                            <a href="login.php" class="dropdown-link">🔐 Login</a>
                            <a href="register.php" class="dropdown-link">📝 Register</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero" style="background-image: url('assets/images/banners/hero-banner.jpg');" onerror="this.style.backgroundImage='url(https://via.placeholder.com/1920x1080/8b0000/ffffff?text=The+Bagh+Villash+Gallery)'">
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <h1 class="hero-title">Our Royal Gallery</h1>
            <p class="hero-subtitle">Experience the luxury and elegance of The Bagh Villash</p>
            <div class="hero-buttons">
                <a href="#gallery" class="btn btn-primary">View Gallery</a>
                <a href="index.php#reservation" class="btn btn-secondary">Book Table</a>
            </div>
        </div>
    </section>

    <!-- Gallery Section -->
    <section id="gallery" class="section gallery-section">
        <div class="container">
            <h2 class="section-title">Our Royal Gallery</h2>
            <p class="section-subtitle">Experience the luxury and elegance of The Bagh Villash</p>
            <div class="gallery-grid" style="display: grid !important; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 25px; margin-top: 50px; width: 100%;">
                <div class="gallery-item" data-category="food" style="position: relative; overflow: hidden; border-radius: 12px; cursor: pointer; height: 300px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1); background-color: #faf8f5; display: block; visibility: visible;">
                    <div class="gallery-image-wrapper" style="position: relative; width: 100%; height: 100%; min-height: 250px; display: flex; align-items: center; justify-content: center;">
                        <img src="assets/images/food/burger1.jpg" alt="Gourmet Burger" class="gallery-image" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease;" onerror="this.src='https://via.placeholder.com/600x450/c9a227/ffffff?text=Gourmet+Burger'">
                        <div class="gallery-overlay" style="position: absolute; inset: 0; background: linear-gradient(135deg, rgba(201, 162, 39, 0.85) 0%, rgba(139, 0, 0, 0.75) 100%); opacity: 0; transition: opacity 0.4s ease; display: flex; align-items: center; justify-content: center;">
                            <div class="gallery-content" style="text-align: center; color: white; padding: 20px; transform: translateY(20px); transition: transform 0.4s ease;">
                                <h3 class="gallery-title" style="font-family: 'Playfair Display', 'Georgia', serif; font-size: 24px; font-weight: 700; margin-bottom: 8px; color: white; text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);">Gourmet Burger</h3>
                                <p class="gallery-category" style="font-size: 14px; font-weight: 500; color: rgba(255, 255, 255, 0.9); margin-bottom: 15px; letter-spacing: 1px; text-transform: uppercase;">Signature Dish</p>
                                <span class="gallery-icon" style="font-size: 48px; display: block; animation: float 3s ease-in-out infinite;">🍔</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="gallery-item" data-category="interior" style="position: relative; overflow: hidden; border-radius: 12px; cursor: pointer; height: 300px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1); background-color: #faf8f5; display: block; visibility: visible;">
                    <div class="gallery-image-wrapper" style="position: relative; width: 100%; height: 100%; min-height: 250px; display: flex; align-items: center; justify-content: center;">
                        <img src="assets/images/food/pizza1.jpg" alt="Royal Interior" class="gallery-image" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease;" onerror="this.src='https://via.placeholder.com/600x450/8b0000/ffffff?text=Royal+Interior'">
                        <div class="gallery-overlay" style="position: absolute; inset: 0; background: linear-gradient(135deg, rgba(201, 162, 39, 0.85) 0%, rgba(139, 0, 0, 0.75) 100%); opacity: 0; transition: opacity 0.4s ease; display: flex; align-items: center; justify-content: center;">
                            <div class="gallery-content" style="text-align: center; color: white; padding: 20px; transform: translateY(20px); transition: transform 0.4s ease;">
                                <h3 class="gallery-title" style="font-family: 'Playfair Display', 'Georgia', serif; font-size: 24px; font-weight: 700; margin-bottom: 8px; color: white; text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);">Royal Interior</h3>
                                <p class="gallery-category" style="font-size: 14px; font-weight: 500; color: rgba(255, 255, 255, 0.9); margin-bottom: 15px; letter-spacing: 1px; text-transform: uppercase;">Dining Hall</p>
                                <span class="gallery-icon" style="font-size: 48px; display: block; animation: float 3s ease-in-out infinite;">🏛️</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="gallery-item" data-category="chef" style="position: relative; overflow: hidden; border-radius: 12px; cursor: pointer; height: 300px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1); background-color: #faf8f5; display: block; visibility: visible;">
                    <div class="gallery-image-wrapper" style="position: relative; width: 100%; height: 100%; min-height: 250px; display: flex; align-items: center; justify-content: center;">
                        <img src="assets/images/food/dessert1.jpg" alt="Chef's Special" class="gallery-image" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease;" onerror="this.src='https://via.placeholder.com/600x450/c9a227/ffffff?text=Chef%27s+Special'">
                        <div class="gallery-overlay" style="position: absolute; inset: 0; background: linear-gradient(135deg, rgba(201, 162, 39, 0.85) 0%, rgba(139, 0, 0, 0.75) 100%); opacity: 0; transition: opacity 0.4s ease; display: flex; align-items: center; justify-content: center;">
                            <div class="gallery-content" style="text-align: center; color: white; padding: 20px; transform: translateY(20px); transition: transform 0.4s ease;">
                                <h3 class="gallery-title" style="font-family: 'Playfair Display', 'Georgia', serif; font-size: 24px; font-weight: 700; margin-bottom: 8px; color: white; text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);">Chef's Special</h3>
                                <p class="gallery-category" style="font-size: 14px; font-weight: 500; color: rgba(255, 255, 255, 0.9); margin-bottom: 15px; letter-spacing: 1px; text-transform: uppercase;">Culinary Art</p>
                                <span class="gallery-icon" style="font-size: 48px; display: block; animation: float 3s ease-in-out infinite;">👨‍🍳</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="gallery-item" data-category="food" style="position: relative; overflow: hidden; border-radius: 12px; cursor: pointer; height: 300px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1); background-color: #faf8f5; display: block; visibility: visible;">
                    <div class="gallery-image-wrapper" style="position: relative; width: 100%; height: 100%; min-height: 250px; display: flex; align-items: center; justify-content: center;">
                        <img src="assets/images/food/drink1.jpg" alt="Premium Drinks" class="gallery-image" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease;" onerror="this.src='https://via.placeholder.com/600x450/8b0000/ffffff?text=Premium+Drinks'">
                        <div class="gallery-overlay" style="position: absolute; inset: 0; background: linear-gradient(135deg, rgba(201, 162, 39, 0.85) 0%, rgba(139, 0, 0, 0.75) 100%); opacity: 0; transition: opacity 0.4s ease; display: flex; align-items: center; justify-content: center;">
                            <div class="gallery-content" style="text-align: center; color: white; padding: 20px; transform: translateY(20px); transition: transform 0.4s ease;">
                                <h3 class="gallery-title" style="font-family: 'Playfair Display', 'Georgia', serif; font-size: 24px; font-weight: 700; margin-bottom: 8px; color: white; text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);">Premium Drinks</h3>
                                <p class="gallery-category" style="font-size: 14px; font-weight: 500; color: rgba(255, 255, 255, 0.9); margin-bottom: 15px; letter-spacing: 1px; text-transform: uppercase;">Beverages</p>
                                <span class="gallery-icon" style="font-size: 48px; display: block; animation: float 3s ease-in-out infinite;">🍷</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="gallery-item" data-category="dining" style="position: relative; overflow: hidden; border-radius: 12px; cursor: pointer; height: 300px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1); background-color: #faf8f5; display: block; visibility: visible;">
                    <div class="gallery-image-wrapper" style="position: relative; width: 100%; height: 100%; min-height: 250px; display: flex; align-items: center; justify-content: center;">
                        <img src="assets/images/food/burger2.jpg" alt="Dining Experience" class="gallery-image" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease;" onerror="this.src='https://via.placeholder.com/600x450/c9a227/ffffff?text=Dining+Experience'">
                        <div class="gallery-overlay" style="position: absolute; inset: 0; background: linear-gradient(135deg, rgba(201, 162, 39, 0.85) 0%, rgba(139, 0, 0, 0.75) 100%); opacity: 0; transition: opacity 0.4s ease; display: flex; align-items: center; justify-content: center;">
                            <div class="gallery-content" style="text-align: center; color: white; padding: 20px; transform: translateY(20px); transition: transform 0.4s ease;">
                                <h3 class="gallery-title" style="font-family: 'Playfair Display', 'Georgia', serif; font-size: 24px; font-weight: 700; margin-bottom: 8px; color: white; text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);">Dining Experience</h3>
                                <p class="gallery-category" style="font-size: 14px; font-weight: 500; color: rgba(255, 255, 255, 0.9); margin-bottom: 15px; letter-spacing: 1px; text-transform: uppercase;">Royal Service</p>
                                <span class="gallery-icon" style="font-size: 48px; display: block; animation: float 3s ease-in-out infinite;">🍽️</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="gallery-item" data-category="food" style="position: relative; overflow: hidden; border-radius: 12px; cursor: pointer; height: 300px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1); background-color: #faf8f5; display: block; visibility: visible;">
                    <div class="gallery-image-wrapper" style="position: relative; width: 100%; height: 100%; min-height: 250px; display: flex; align-items: center; justify-content: center;">
                        <img src="assets/images/food/pizza2.jpg" alt="Artisan Pizza" class="gallery-image" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease;" onerror="this.src='https://via.placeholder.com/600x450/8b0000/ffffff?text=Artisan+Pizza'">
                        <div class="gallery-overlay" style="position: absolute; inset: 0; background: linear-gradient(135deg, rgba(201, 162, 39, 0.85) 0%, rgba(139, 0, 0, 0.75) 100%); opacity: 0; transition: opacity 0.4s ease; display: flex; align-items: center; justify-content: center;">
                            <div class="gallery-content" style="text-align: center; color: white; padding: 20px; transform: translateY(20px); transition: transform 0.4s ease;">
                                <h3 class="gallery-title" style="font-family: 'Playfair Display', 'Georgia', serif; font-size: 24px; font-weight: 700; margin-bottom: 8px; color: white; text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);">Artisan Pizza</h3>
                                <p class="gallery-category" style="font-size: 14px; font-weight: 500; color: rgba(255, 255, 255, 0.9); margin-bottom: 15px; letter-spacing: 1px; text-transform: uppercase;">Italian Cuisine</p>
                                <span class="gallery-icon" style="font-size: 48px; display: block; animation: float 3s ease-in-out infinite;">🍕</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="gallery-item" data-category="chef" style="position: relative; overflow: hidden; border-radius: 12px; cursor: pointer; height: 300px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1); background-color: #faf8f5; display: block; visibility: visible;">
                    <div class="gallery-image-wrapper" style="position: relative; width: 100%; height: 100%; min-height: 250px; display: flex; align-items: center; justify-content: center;">
                        <img src="assets/images/food/dessert2.jpg" alt="Pastry Art" class="gallery-image" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease;" onerror="this.src='https://via.placeholder.com/600x450/c9a227/ffffff?text=Pastry+Art'">
                        <div class="gallery-overlay" style="position: absolute; inset: 0; background: linear-gradient(135deg, rgba(201, 162, 39, 0.85) 0%, rgba(139, 0, 0, 0.75) 100%); opacity: 0; transition: opacity 0.4s ease; display: flex; align-items: center; justify-content: center;">
                            <div class="gallery-content" style="text-align: center; color: white; padding: 20px; transform: translateY(20px); transition: transform 0.4s ease;">
                                <h3 class="gallery-title" style="font-family: 'Playfair Display', 'Georgia', serif; font-size: 24px; font-weight: 700; margin-bottom: 8px; color: white; text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);">Pastry Art</h3>
                                <p class="gallery-category" style="font-size: 14px; font-weight: 500; color: rgba(255, 255, 255, 0.9); margin-bottom: 15px; letter-spacing: 1px; text-transform: uppercase;">Sweet Delights</p>
                                <span class="gallery-icon" style="font-size: 48px; display: block; animation: float 3s ease-in-out infinite;">🧁</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="gallery-item" data-category="interior" style="position: relative; overflow: hidden; border-radius: 12px; cursor: pointer; height: 300px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1); background-color: #faf8f5; display: block; visibility: visible;">
                    <div class="gallery-image-wrapper" style="position: relative; width: 100%; height: 100%; min-height: 250px; display: flex; align-items: center; justify-content: center;">
                        <img src="assets/images/food/drinks2.jpg" alt="Lounge Area" class="gallery-image" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease;" onerror="this.src='https://via.placeholder.com/600x450/8b0000/ffffff?text=Lounge+Area'">
                        <div class="gallery-overlay" style="position: absolute; inset: 0; background: linear-gradient(135deg, rgba(201, 162, 39, 0.85) 0%, rgba(139, 0, 0, 0.75) 100%); opacity: 0; transition: opacity 0.4s ease; display: flex; align-items: center; justify-content: center;">
                            <div class="gallery-content" style="text-align: center; color: white; padding: 20px; transform: translateY(20px); transition: transform 0.4s ease;">
                                <h3 class="gallery-title" style="font-family: 'Playfair Display', 'Georgia', serif; font-size: 24px; font-weight: 700; margin-bottom: 8px; color: white; text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);">Lounge Area</h3>
                                <p class="gallery-category" style="font-size: 14px; font-weight: 500; color: rgba(255, 255, 255, 0.9); margin-bottom: 15px; letter-spacing: 1px; text-transform: uppercase;">Relaxation</p>
                                <span class="gallery-icon" style="font-size: 48px; display: block; animation: float 3s ease-in-out infinite;">🛋️</span>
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
    <a href="index.php#reservation" style="position: fixed; bottom: 30px; right: 100px; padding: 15px 25px; background: var(--bg-gold); border-radius: 30px; color: white; font-weight: 600; box-shadow: 0 4px 20px rgba(201, 162, 39, 0.4); z-index: 1000; transition: var(--transition); text-decoration: none;">📅 Book Table</a>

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
