<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';

// Check if admin is logged in
if (!isAdminLoggedIn()) {
    redirect('login.php');
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'add') {
        $name = sanitize($_POST['name']);
        $description = sanitize($_POST['description']);
        $category = sanitize($_POST['category']);
        $price = floatval($_POST['price']);
        $image = sanitize($_POST['image']);
        $rating = floatval($_POST['rating']);
        
        $stmt = $db->prepare("INSERT INTO products (name, description, category, price, image, rating) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$name, $description, $category, $price, $image, $rating]);
        
        setFlashMessage('success', 'Product added successfully!');
        redirect('products.php');
        
    } elseif ($action === 'edit') {
        $id = intval($_POST['id']);
        $name = sanitize($_POST['name']);
        $description = sanitize($_POST['description']);
        $category = sanitize($_POST['category']);
        $price = floatval($_POST['price']);
        $image = sanitize($_POST['image']);
        $rating = floatval($_POST['rating']);
        $is_available = isset($_POST['is_available']) ? 1 : 0;
        
        $stmt = $db->prepare("UPDATE products SET name=?, description=?, category=?, price=?, image=?, rating=?, is_available=? WHERE id=?");
        $stmt->execute([$name, $description, $category, $price, $image, $rating, $is_available, $id]);
        
        setFlashMessage('success', 'Product updated successfully!');
        redirect('products.php');
        
    } elseif ($action === 'delete') {
        $id = intval($_POST['id']);
        $stmt = $db->prepare("DELETE FROM products WHERE id=?");
        $stmt->execute([$id]);
        
        setFlashMessage('success', 'Product deleted successfully!');
        redirect('products.php');
    }
}

// Get all products
$stmt = $db->query("SELECT * FROM products ORDER BY created_at DESC");
$products = $stmt->fetchAll();

// Get product for editing
$edit_product = null;
if (isset($_GET['edit'])) {
    $stmt = $db->prepare("SELECT * FROM products WHERE id=?");
    $stmt->execute([intval($_GET['edit'])]);
    $edit_product = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products - Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="admin-layout">
        <!-- Sidebar -->
        <aside class="admin-sidebar">
            <div class="admin-logo">🍕 Admin Panel</div>
            <nav class="admin-nav">
                <a href="dashboard.php" class="admin-nav-link">📊 Dashboard</a>
                <a href="products.php" class="admin-nav-link active">🍔 Products</a>
                <a href="orders.php" class="admin-nav-link">📦 Orders</a>
                <a href="customers.php" class="admin-nav-link">👥 Customers</a>
                <a href="../index.php" class="admin-nav-link">🏠 View Site</a>
                <a href="logout.php" class="admin-nav-link">🚪 Logout</a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="admin-content">
            <div class="admin-header">
                <h1 class="admin-title">Products</h1>
                <button onclick="document.getElementById('addModal').style.display='block'" class="btn btn-primary">Add New Product</button>
            </div>

            <?php displayFlashMessage(); ?>

            <!-- Products Table -->
            <div style="background-color: var(--bg-white); border-radius: var(--radius); padding: 30px; box-shadow: var(--shadow);">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Rating</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $product): ?>
                            <tr>
                                <td>
                                    <img src="../assets/images/food/<?php echo $product['image'] ?: 'placeholder.jpg'; ?>" alt="" style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px;">
                                </td>
                                <td><?php echo htmlspecialchars($product['name']); ?></td>
                                <td><?php echo ucfirst($product['category']); ?></td>
                                <td><?php echo formatPrice($product['price']); ?></td>
                                <td><?php echo $product['rating']; ?> ⭐</td>
                                <td>
                                    <span style="padding: 5px 10px; border-radius: 20px; font-size: 12px; background-color: <?php echo $product['is_available'] ? '#d4edda' : '#f8d7da'; ?>;">
                                        <?php echo $product['is_available'] ? 'Available' : 'Unavailable'; ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="?edit=<?php echo $product['id']; ?>" class="btn btn-sm btn-outline">Edit</a>
                                    <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure?');">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
                                        <button type="submit" class="btn btn-sm" style="background-color: #dc3545; color: white;">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <!-- Add Product Modal -->
    <div id="addModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;">
        <div style="background-color: var(--bg-white); padding: 30px; border-radius: var(--radius); max-width: 500px; width: 90%; max-height: 90vh; overflow-y: auto;">
            <h2 style="margin-bottom: 20px;">Add New Product</h2>
            <form method="POST" action="">
                <input type="hidden" name="action" value="add">
                <div class="form-group">
                    <label class="form-label">Product Name *</label>
                    <input type="text" class="form-control" name="name" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Description</label>
                    <textarea class="form-control" name="description" rows="3"></textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Category *</label>
                    <select class="form-select" name="category" required>
                        <option value="pizza">Pizza</option>
                        <option value="burger">Burger</option>
                        <option value="drinks">Drinks</option>
                        <option value="dessert">Dessert</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Price *</label>
                    <input type="number" step="0.01" class="form-control" name="price" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Image Filename</label>
                    <input type="text" class="form-control" name="image" placeholder="pizza1.jpg">
                </div>
                <div class="form-group">
                    <label class="form-label">Rating</label>
                    <input type="number" step="0.1" min="0" max="5" class="form-control" name="rating" value="0">
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Add Product</button>
                    <button type="button" onclick="document.getElementById('addModal').style.display='none'" class="btn btn-outline">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Product Modal -->
    <?php if ($edit_product): ?>
    <div id="editModal" style="display: block; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;">
        <div style="background-color: var(--bg-white); padding: 30px; border-radius: var(--radius); max-width: 500px; width: 90%; max-height: 90vh; overflow-y: auto;">
            <h2 style="margin-bottom: 20px;">Edit Product</h2>
            <form method="POST" action="">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" value="<?php echo $edit_product['id']; ?>">
                <div class="form-group">
                    <label class="form-label">Product Name *</label>
                    <input type="text" class="form-control" name="name" value="<?php echo htmlspecialchars($edit_product['name']); ?>" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Description</label>
                    <textarea class="form-control" name="description" rows="3"><?php echo htmlspecialchars($edit_product['description']); ?></textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Category *</label>
                    <select class="form-select" name="category" required>
                        <option value="pizza" <?php echo $edit_product['category'] === 'pizza' ? 'selected' : ''; ?>>Pizza</option>
                        <option value="burger" <?php echo $edit_product['category'] === 'burger' ? 'selected' : ''; ?>>Burger</option>
                        <option value="drinks" <?php echo $edit_product['category'] === 'drinks' ? 'selected' : ''; ?>>Drinks</option>
                        <option value="dessert" <?php echo $edit_product['category'] === 'dessert' ? 'selected' : ''; ?>>Dessert</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Price *</label>
                    <input type="number" step="0.01" class="form-control" name="price" value="<?php echo $edit_product['price']; ?>" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Image Filename</label>
                    <input type="text" class="form-control" name="image" value="<?php echo htmlspecialchars($edit_product['image']); ?>" placeholder="pizza1.jpg">
                </div>
                <div class="form-group">
                    <label class="form-label">Rating</label>
                    <input type="number" step="0.1" min="0" max="5" class="form-control" name="rating" value="<?php echo $edit_product['rating']; ?>">
                </div>
                <div class="form-group">
                    <label class="form-check">
                        <input type="checkbox" class="form-check-input" name="is_available" <?php echo $edit_product['is_available'] ? 'checked' : ''; ?>>
                        Available
                    </label>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Update Product</button>
                    <a href="products.php" class="btn btn-outline">Cancel</a>
                </div>
            </form>
        </div>
    </div>
    <?php endif; ?>
</body>
</html>
