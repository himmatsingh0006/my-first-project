# Foodie Restaurant

A fully responsive modern restaurant ecommerce website built with HTML, CSS, JavaScript, PHP, and MySQL.

## Features

### User Features
- **Home Page**: Modern hero section with food banner, featured dishes, customer reviews
- **Menu Page**: Display food items with category filters (pizza, burger, drinks, dessert), search functionality
- **Cart System**: Add to cart, remove items, update quantity, total price calculation
- **Checkout Page**: Customer details form, delivery address, payment options (COD, UPI, Card)
- **User Authentication**: Register, login, logout, forgot password
- **Wishlist**: Save favorite items for later
- **Order Tracking**: View order history with status updates
- **Dark Mode**: Toggle between light and dark themes
- **Responsive Design**: Fully responsive for mobile, tablet, and desktop

### Admin Features
- **Admin Dashboard**: Sales statistics, recent orders overview
- **Product Management**: Add, edit, delete food items
- **Order Management**: View and update order status
- **Customer Management**: View customer details and order history
- **Sales Dashboard**: Track total revenue and orders

## Tech Stack

- **Frontend**: HTML5, CSS3, JavaScript
- **Backend**: PHP
- **Database**: MySQL
- **Design**: Custom CSS with CSS variables for theming

## Project Structure

```
foodie-restaurant/
├── admin/                    # Admin panel
│   ├── dashboard.php        # Admin dashboard
│   ├── products.php         # Product management
│   ├── orders.php           # Order management
│   ├── customers.php        # Customer management
│   ├── login.php            # Admin login
│   └── logout.php           # Admin logout
├── api/                     # API endpoints
│   ├── cart.php             # Cart operations
│   └── wishlist.php         # Wishlist operations
├── assets/                  # Static assets
│   ├── css/
│   │   └── style.css        # Main stylesheet
│   ├── js/
│   │   └── main.js          # Main JavaScript
│   └── images/
│       ├── food/            # Food item images
│       ├── banners/         # Banner images
│       └── icons/           # Icon images
├── includes/                # PHP includes
│   ├── config.php           # Configuration
│   ├── db.php               # Database connection
│   └── functions.php        # Helper functions
├── pages/                   # Additional pages
├── database.sql             # Database schema
├── index.php                # Home page
├── menu.php                 # Menu page
├── cart.php                 # Cart page
├── checkout.php             # Checkout page
├── register.php             # User registration
├── login.php                # User login
├── logout.php               # User logout
├── forgot-password.php      # Forgot password
├── about.php                # About page
├── contact.php              # Contact page
├── wishlist.php             # Wishlist page
├── orders.php               # User orders
└── order-confirmation.php   # Order confirmation
```

## Installation

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web server (Apache/Nginx) or PHP built-in server

### Setup Instructions

1. **Clone or download the project**
   ```bash
   cd foodie-restaurant
   ```

2. **Configure Database**
   - Create a new MySQL database named `foodie_restaurant`
   - Import the database schema:
     ```bash
     mysql -u root -p foodie_restaurant < database.sql
     ```

3. **Update Database Configuration**
   - Edit `includes/config.php` and update the database credentials:
     ```php
     define('DB_HOST', 'localhost');
     define('DB_USER', 'root');
     define('DB_PASS', '');
     define('DB_NAME', 'foodie_restaurant');
     ```

4. **Update Site URL**
   - In `includes/config.php`, update the site URL:
     ```php
     define('SITE_URL', 'http://localhost/foodie-restaurant');
     ```

5. **Start the Server**
   - Using PHP built-in server:
     ```bash
     php -S localhost:8000
     ```
   - Or configure your web server (Apache/Nginx) to point to the project directory

6. **Access the Application**
   - Frontend: `http://localhost:8000`
   - Admin Panel: `http://localhost:8000/admin/login.php`

## Running with Docker

Build and start the PHP/Apache application image:

```bash
docker build -t the-bagh-villash .
docker run --rm -p 8080:80 \
  -e DB_HOST=host.docker.internal \
  -e DB_USER=root \
  -e DB_PASS=your-database-password \
  -e DB_NAME=foodie_restaurant \
  the-bagh-villash
```

The database must be running separately and reachable from the container. Set
`DB_HOST`, `DB_USER`, `DB_PASS`, and `DB_NAME` to match your MySQL server; when
using Docker Compose, `DB_HOST` can be the MySQL service name. The app is then
available at `http://localhost:8080`.

## Default Credentials

### Admin Account
- **Username**: admin
- **Password**: admin123

### Default User
- Register a new account through the registration page

## Database Schema

The database includes the following tables:
- `users` - User accounts
- `admin` - Admin accounts
- `products` - Food items
- `orders` - Customer orders
- `order_items` - Items in each order
- `payments` - Payment information
- `wishlist` - User wishlist items
- `reviews` - Product reviews

## Features in Detail

### Cart System
- Add items to cart
- Update quantities
- Remove items
- Real-time price calculation
- Session-based cart storage

### Order Management
- Order status tracking (pending, confirmed, preparing, out_for_delivery, delivered, cancelled)
- Order history for users
- Admin can update order status
- Order confirmation page

### Payment Options
- Cash on Delivery (COD)
- UPI
- Credit/Debit Card

### Dark Mode
- Toggle between light and dark themes
- Theme preference saved in localStorage
- CSS variables for easy theming

### Responsive Design
- Mobile-first approach
- Breakpoints for tablet and desktop
- Hamburger menu for mobile

## Customization

### Adding New Products
1. Login to admin panel
2. Go to Products page
3. Click "Add New Product"
4. Fill in product details
5. Upload product image to `assets/images/food/`

### Changing Colors
Edit the CSS variables in `assets/css/style.css`:
```css
:root {
    --primary-color: #ff6b35;
    --secondary-color: #2c3e50;
    /* ... other variables */
}
```

### Adding New Pages
1. Create a new PHP file in the root directory
2. Include the necessary files:
   ```php
   require_once 'includes/db.php';
   require_once 'includes/functions.php';
   ```
3. Use the existing navbar and footer components

## Security Notes

- Passwords are hashed using PHP's `password_hash()`
- SQL injection prevention using prepared statements
- XSS prevention using input sanitization
- Session management for authentication
- CSRF protection should be added for production

## Future Enhancements

- Email notifications for orders
- Real-time order tracking
- Payment gateway integration (Stripe, PayPal)
- Product reviews and ratings
- Advanced search and filtering
- Coupon/discount system
- Multi-language support
- Mobile app version

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Mobile browsers (iOS Safari, Chrome Mobile)

## License

This project is for educational purposes. Feel free to use and modify as needed.

## Support

For issues or questions, please contact the development team.

## Credits

- Built with ❤️ using PHP, MySQL, HTML, CSS, and JavaScript
- Icons: Emoji and Unicode characters
- Images: Placeholder images (replace with your own)

---

**Note**: This is a demonstration project. For production use, additional security measures, error handling, and testing should be implemented.
