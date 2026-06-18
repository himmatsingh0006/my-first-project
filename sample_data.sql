-- Sample Users and Reviews

-- Insert Sample Users
INSERT INTO users (full_name, email, password, phone, address) VALUES 
('Rajesh Kumar', 'rajesh@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '9876543210', '123 Main Street, Jaipur'),
('Priya Sharma', 'priya@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '9876543211', '456 Park Road, Udaipur'),
('Amit Patel', 'amit@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '9876543212', '789 Lake View, Jodhpur');

-- Insert Sample Reviews
INSERT INTO reviews (user_id, product_id, rating, comment) VALUES 
(1, 1, 5, 'Absolutely delicious! The Royal Burger was amazing with perfect seasoning and fresh ingredients.'), 
(2, 2, 5, 'Best pizza I have ever had! The Royal Pizza is a must-try for anyone visiting.'), 
(3, 3, 4, 'Great butter chicken with authentic flavors. Will definitely come back again.'), 
(1, 4, 5, 'The biryani was fragrant and perfectly cooked. A true royal experience.'), 
(2, 5, 4, 'Gulab Jamun was sweet and soft - just like homemade. Perfect dessert!'), 
(3, 6, 5, 'Refreshing mango lassi that complemented our meal perfectly.');
