<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';

// Check if admin is logged in
if (!isAdminLoggedIn()) {
    redirect('login.php');
}

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_status') {
    $order_id = intval($_POST['order_id']);
    $status = sanitize($_POST['status']);
    
    $stmt = $db->prepare("UPDATE orders SET status=? WHERE id=?");
    $stmt->execute([$status, $order_id]);
    
    setFlashMessage('success', 'Order status updated successfully!');
    redirect('orders.php');
}

// Get all orders
$stmt = $db->query("SELECT o.*, u.full_name, u.email FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.order_date DESC");
$orders = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders - Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="admin-layout">
        <!-- Sidebar -->
        <aside class="admin-sidebar">
            <div class="admin-logo">🍕 Admin Panel</div>
            <nav class="admin-nav">
                <a href="dashboard.php" class="admin-nav-link">📊 Dashboard</a>
                <a href="products.php" class="admin-nav-link">🍔 Products</a>
                <a href="orders.php" class="admin-nav-link active">📦 Orders</a>
                <a href="customers.php" class="admin-nav-link">👥 Customers</a>
                <a href="../index.php" class="admin-nav-link">🏠 View Site</a>
                <a href="logout.php" class="admin-nav-link">🚪 Logout</a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="admin-content">
            <div class="admin-header">
                <h1 class="admin-title">Orders</h1>
            </div>

            <?php displayFlashMessage(); ?>

            <!-- Orders Table -->
            <div style="background-color: var(--bg-white); border-radius: var(--radius); padding: 30px; box-shadow: var(--shadow);">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Order #</th>
                            <th>Customer</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Address</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                            <tr>
                                <td><?php echo $order['order_number']; ?></td>
                                <td>
                                    <div><?php echo htmlspecialchars($order['full_name']); ?></div>
                                    <small style="color: var(--text-light);"><?php echo htmlspecialchars($order['email']); ?></small>
                                </td>
                                <td><?php echo formatPrice($order['total_amount']); ?></td>
                                <td>
                                    <span style="padding: 5px 10px; border-radius: 20px; font-size: 12px; background-color: <?php 
                                        echo match($order['status']) {
                                            'pending' => '#fff3cd',
                                            'confirmed' => '#d1ecf1',
                                            'preparing' => '#d4edda',
                                            'out_for_delivery' => '#cce5ff',
                                            'delivered' => '#d4edda',
                                            'cancelled' => '#f8d7da',
                                        };
                                    ?>;">
                                        <?php echo getOrderStatusText($order['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo htmlspecialchars(substr($order['delivery_address'], 0, 30)); ?>...</td>
                                <td><?php echo date('M d, Y', strtotime($order['order_date'])); ?></td>
                                <td>
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="action" value="update_status">
                                        <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                        <select name="status" class="form-select" style="padding: 5px; font-size: 12px; width: auto;" onchange="this.form.submit()">
                                            <option value="pending" <?php echo $order['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                            <option value="confirmed" <?php echo $order['status'] === 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                            <option value="preparing" <?php echo $order['status'] === 'preparing' ? 'selected' : ''; ?>>Preparing</option>
                                            <option value="out_for_delivery" <?php echo $order['status'] === 'out_for_delivery' ? 'selected' : ''; ?>>Out for Delivery</option>
                                            <option value="delivered" <?php echo $order['status'] === 'delivered' ? 'selected' : ''; ?>>Delivered</option>
                                            <option value="cancelled" <?php echo $order['status'] === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                        </select>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>
