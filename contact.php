<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $subject = sanitize($_POST['subject']);
    $message = sanitize($_POST['message']);
    
    if (empty($name) || empty($email) || empty($message)) {
        $error = 'All fields are required';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email format';
    } else {
        // In a real application, you would send an email
        $success = 'Message sent successfully! We will get back to you soon.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - The Bagh Villash</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar" style="position: fixed !important; top: 0; left: 0; right: 0; width: 100%; z-index: 1000;">
        <div class="navbar-container">
            <a href="index.php" class="navbar-brand">
                👑 The Bagh Villash
            </a>
            <div class="navbar-toggle" onclick="toggleMobileMenu()">☰</div>
            <ul class="navbar-menu">
                <li><a href="index.php" class="navbar-link">Home</a></li>
                <li><a href="about.php" class="navbar-link">About</a></li>
                <li><a href="menu.php" class="navbar-link">Menu</a></li>
                <li><a href="contact.php" class="navbar-link active">Contact</a></li>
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

    <!-- Contact Section -->
    <section class="section" style="background: linear-gradient(135deg, var(--bg-light) 0%, var(--bg-white) 100%);">
        <div class="container">
            <h1 class="section-title">Contact Us</h1>
            <p class="section-subtitle">We'd love to hear from you</p>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 40px; margin-top: 50px;">
                <!-- Contact Form -->
                <div style="background: linear-gradient(135deg, var(--bg-white) 0%, var(--bg-light) 100%); border: 2px solid var(--border-color); border-radius: var(--radius-lg); padding: 40px; box-shadow: var(--shadow-lg);">
                    <h2 style="margin-bottom: 30px; font-family: var(--font-heading); color: var(--primary-color); font-size: 28px;">Send us a Message</h2>
                    
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    
                    <?php if ($success): ?>
                        <div class="alert alert-success"><?php echo $success; ?></div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <div class="form-group" style="margin-bottom: 20px;">
                            <label class="form-label" style="display: block; margin-bottom: 8px; font-weight: 600;">Your Name *</label>
                            <input type="text" class="form-control" name="name" value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" required style="width: 100%; padding: 15px; border: 2px solid var(--border-color); border-radius: 10px; font-size: 16px;">
                        </div>
                        
                        <div class="form-group" style="margin-bottom: 20px;">
                            <label class="form-label" style="display: block; margin-bottom: 8px; font-weight: 600;">Email *</label>
                            <input type="email" class="form-control" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required style="width: 100%; padding: 15px; border: 2px solid var(--border-color); border-radius: 10px; font-size: 16px;">
                        </div>
                        
                        <div class="form-group" style="margin-bottom: 20px;">
                            <label class="form-label" style="display: block; margin-bottom: 8px; font-weight: 600;">Subject</label>
                            <input type="text" class="form-control" name="subject" value="<?php echo htmlspecialchars($_POST['subject'] ?? ''); ?>" style="width: 100%; padding: 15px; border: 2px solid var(--border-color); border-radius: 10px; font-size: 16px;">
                        </div>
                        
                        <div class="form-group" style="margin-bottom: 20px;">
                            <label class="form-label" style="display: block; margin-bottom: 8px; font-weight: 600;">Message *</label>
                            <textarea class="form-control" name="message" rows="5" required style="width: 100%; padding: 15px; border: 2px solid var(--border-color); border-radius: 10px; font-size: 16px; resize: vertical;"><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-primary" style="width: 100%; padding: 15px; border-radius: 30px; background: var(--bg-gold); border: none; color: white; font-size: 18px; font-weight: 700; cursor: pointer; transition: var(--transition);">Send Message</button>
                    </form>
                </div>

                <!-- Contact Info & Map -->
                <div>
                    <!-- Contact Info Cards -->
                    <div style="background: linear-gradient(135deg, var(--bg-white) 0%, var(--bg-light) 100%); border: 2px solid var(--border-color); border-radius: var(--radius-lg); padding: 40px; box-shadow: var(--shadow-lg); margin-bottom: 30px;">
                        <h2 style="margin-bottom: 30px; font-family: var(--font-heading); color: var(--primary-color); font-size: 28px;">Contact Information</h2>
                        
                        <div style="margin-bottom: 25px;">
                            <div style="display: flex; gap: 20px; align-items: flex-start;">
                                <div style="font-size: 32px; color: var(--primary-color);">📍</div>
                                <div>
                                    <h4 style="margin-bottom: 8px; font-family: var(--font-heading); color: var(--secondary-color);">Address</h4>
                                    <p style="color: var(--text-light); line-height: 1.6;">123 Ranthombhar Road, The Bagh Villash, Rajasthan, India 322001</p>
                                </div>
                            </div>
                        </div>
                        
                        <div style="margin-bottom: 25px;">
                            <div style="display: flex; gap: 20px; align-items: flex-start;">
                                <div style="font-size: 32px; color: var(--primary-color);">📞</div>
                                <div>
                                    <h4 style="margin-bottom: 8px; font-family: var(--font-heading); color: var(--secondary-color);">Phone</h4>
                                    <p style="color: var(--text-light); line-height: 1.6;">+91 123 456 7890</p>
                                </div>
                            </div>
                        </div>
                        
                        <div style="margin-bottom: 25px;">
                            <div style="display: flex; gap: 20px; align-items: flex-start;">
                                <div style="font-size: 32px; color: var(--primary-color);">✉️</div>
                                <div>
                                    <h4 style="margin-bottom: 8px; font-family: var(--font-heading); color: var(--secondary-color);">Email</h4>
                                    <p style="color: var(--text-light); line-height: 1.6;">bagh@bagh.com</p>
                                </div>
                            </div>
                        </div>
                        
                        <div style="margin-bottom: 25px;">
                            <div style="display: flex; gap: 20px; align-items: flex-start;">
                                <div style="font-size: 32px; color: var(--primary-color);">🕐</div>
                                <div>
                                    <h4 style="margin-bottom: 8px; font-family: var(--font-heading); color: var(--secondary-color);">Restaurant Hours</h4>
                                    <p style="color: var(--text-light); line-height: 1.6;">Monday - Sunday: 11:00 AM - 11:00 PM</p>
                                    <p style="color: var(--text-light); line-height: 1.6;">Brunch: 11:00 AM - 3:00 PM</p>
                                    <p style="color: var(--text-light); line-height: 1.6;">Dinner: 7:00 PM - 11:00 PM</p>
                                </div>
                            </div>
                        </div>
                        
                        <h3 style="margin-bottom: 20px; font-family: var(--font-heading); color: var(--primary-color);">Follow Us</h3>
                        <div class="social-links" style="display: flex; gap: 15px;">
                            <a href="#" style="width: 50px; height: 50px; border-radius: 50%; background: var(--primary-color); display: flex; align-items: center; justify-content: center; color: white; text-decoration: none; transition: var(--transition);">f</a>
                            <a href="#" style="width: 50px; height: 50px; border-radius: 50%; background: var(--primary-color); display: flex; align-items: center; justify-content: center; color: white; text-decoration: none; transition: var(--transition);">t</a>
                            <a href="#" style="width: 50px; height: 50px; border-radius: 50%; background: var(--primary-color); display: flex; align-items: center; justify-content: center; color: white; text-decoration: none; transition: var(--transition);">in</a>
                            <a href="#" style="width: 50px; height: 50px; border-radius: 50%; background: var(--primary-color); display: flex; align-items: center; justify-content: center; color: white; text-decoration: none; transition: var(--transition);">ig</a>
                        </div>
                    </div>

                    <!-- Map -->
                    <div style="background: linear-gradient(135deg, var(--bg-white) 0%, var(--bg-light) 100%); border: 2px solid var(--border-color); border-radius: var(--radius-lg); overflow: hidden; box-shadow: var(--shadow-lg); height: 400px;">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3611.123456789!2d75.123456789!3d25.123456789!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMjXCsDAnMjAuMCJOIDc1wrAxNS4wIkU!5e0!3m2!1sen!2sin!4v1234567890" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer" style="background: linear-gradient(135deg, var(--bg-dark) 0%, var(--secondary-color) 100%); color: white; padding: 80px 0 30px;">
        <div class="container">
            <div class="footer-content" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 40px; margin-bottom: 50px;">
                <div class="footer-section">
                    <h3 style="font-family: var(--font-heading); font-size: 28px; margin-bottom: 20px; color: var(--primary-color);">👑 The Bagh Villash</h3>
                    <p style="color: #bdc3c7; line-height: 1.8; margin-bottom: 20px;">Royal Taste, Timeless Experience. Premium palace dining at its finest.</p>
                    <div style="display: flex; gap: 15px;">
                        <a href="#" style="width: 45px; height: 45px; border-radius: 50%; background: var(--primary-color); display: flex; align-items: center; justify-content: center; color: white; text-decoration: none; transition: var(--transition);">f</a>
                        <a href="#" style="width: 45px; height: 45px; border-radius: 50%; background: var(--primary-color); display: flex; align-items: center; justify-content: center; color: white; text-decoration: none; transition: var(--transition);">t</a>
                        <a href="#" style="width: 45px; height: 45px; border-radius: 50%; background: var(--primary-color); display: flex; align-items: center; justify-content: center; color: white; text-decoration: none; transition: var(--transition);">in</a>
                        <a href="#" style="width: 45px; height: 45px; border-radius: 50%; background: var(--primary-color); display: flex; align-items: center; justify-content: center; color: white; text-decoration: none; transition: var(--transition);">ig</a>
                    </div>
                </div>
                <div class="footer-section">
                    <h3 style="font-family: var(--font-heading); font-size: 22px; margin-bottom: 20px; color: var(--primary-color);">Quick Links</h3>
                    <div class="footer-links" style="display: flex; flex-direction: column; gap: 12px;">
                        <a href="index.php" style="color: #bdc3c7; text-decoration: none; transition: var(--transition);">Home</a>
                        <a href="about.php" style="color: #bdc3c7; text-decoration: none; transition: var(--transition);">About Us</a>
                        <a href="menu.php" style="color: #bdc3c7; text-decoration: none; transition: var(--transition);">Menu</a>
                        <a href="#reservation" style="color: #bdc3c7; text-decoration: none; transition: var(--transition);">Reservation</a>
                        <a href="contact.php" style="color: #bdc3c7; text-decoration: none; transition: var(--transition);">Contact</a>
                    </div>
                </div>
                <div class="footer-section">
                    <h3 style="font-family: var(--font-heading); font-size: 22px; margin-bottom: 20px; color: var(--primary-color);">Contact Info</h3>
                    <div class="footer-links" style="display: flex; flex-direction: column; gap: 12px;">
                        <a href="#" style="color: #bdc3c7; text-decoration: none; transition: var(--transition);">📍 123 Ranthombhar Road, The Bagh Villash</a>
                        <a href="#" style="color: #bdc3c7; text-decoration: none; transition: var(--transition);">📞 +91 123 456 7890</a>
                        <a href="#" style="color: #bdc3c7; text-decoration: none; transition: var(--transition);">✉️ bagh@bagh.com</a>
                    </div>
                </div>
                <div class="footer-section">
                    <h3 style="font-family: var(--font-heading); font-size: 22px; margin-bottom: 20px; color: var(--primary-color);">Newsletter</h3>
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
    <a href="https://wa.me/911234567890" target="_blank" style="position: fixed; bottom: 30px; right: 30px; width: 60px; height: 60px; background: #25D366; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 30px; box-shadow: 0 4px 20px rgba(37, 211, 102, 0.4); z-index: 1000; transition: var(--transition); text-decoration: none;">💬</a>

    <!-- Floating Reservation Button -->
    <a href="#reservation" style="position: fixed; bottom: 30px; right: 100px; padding: 15px 25px; background: var(--bg-gold); border-radius: 30px; color: white; font-weight: 600; box-shadow: 0 4px 20px rgba(201, 162, 39, 0.4); z-index: 1000; transition: var(--transition); text-decoration: none;">📅 Book Table</a>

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
