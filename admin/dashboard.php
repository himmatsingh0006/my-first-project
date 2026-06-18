<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';

// Check if admin is logged in
if (!isAdminLoggedIn()) {
    redirect('login.php');
}

// Get statistics
$stmt = $db->query("SELECT COUNT(*) as total FROM products");
$total_products = $stmt->fetch()['total'];

$stmt = $db->query("SELECT COUNT(*) as total FROM orders");
$total_orders = $stmt->fetch()['total'];

$stmt = $db->query("SELECT COUNT(*) as total FROM users");
$total_users = $stmt->fetch()['total'];

$stmt = $db->query("SELECT COALESCE(SUM(total_amount), 0) as total FROM orders WHERE status = 'delivered'");
$total_revenue = $stmt->fetch()['total'];

// Get recent orders
$stmt = $db->query("SELECT o.*, u.full_name FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.order_date DESC LIMIT 5");
$recent_orders = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Foodie Restaurant</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="admin-layout">
        <!-- Sidebar -->
        <aside class="admin-sidebar">
            <div class="admin-logo">🍕 Admin Panel</div>
            <nav class="admin-nav">
                <a href="dashboard.php" class="admin-nav-link active">📊 Dashboard</a>
                <a href="products.php" class="admin-nav-link">🍔 Products</a>
                <a href="orders.php" class="admin-nav-link">📦 Orders</a>
                <a href="customers.php" class="admin-nav-link">👥 Customers</a>
                <a href="../index.php" class="admin-nav-link">🏠 View Site</a>
                <a href="logout.php" class="admin-nav-link">🚪 Logout</a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="admin-content">
            <div class="admin-header">
                <h1 class="admin-title">Dashboard</h1>
                <div>
                    Welcome, <?php echo htmlspecialchars($_SESSION['admin_name']); ?>
                </div>
            </div>

            <!-- Stats Grid -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-value"><?php echo $total_products; ?></div>
                    <div class="stat-label">Total Products</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value"><?php echo $total_orders; ?></div>
                    <div class="stat-label">Total Orders</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value"><?php echo $total_users; ?></div>
                    <div class="stat-label">Total Customers</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value"><?php echo formatPrice($total_revenue); ?></div>
                    <div class="stat-label">Total Revenue</div>
                </div>
            </div>

            <!-- Recent Orders -->
            <div style="background-color: var(--bg-white); border-radius: var(--radius); padding: 30px; box-shadow: var(--shadow);">
                <h2 style="margin-bottom: 20px;">Recent Orders</h2>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Order #</th>
                            <th>Customer</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recent_orders as $order): ?>
                            <tr>
                                <td><?php echo $order['order_number']; ?></td>
                                <td><?php echo htmlspecialchars($order['full_name']); ?></td>
                                <td><?php echo formatPrice($order['total_amount']); ?></td>
                                <td>
                                    <span style="padding: 5px 10px; border-radius: 20px; font-size: 12px; background-color: <?php echo $order['status'] === 'delivered' ? '#d4edda' : '#fff3cd'; ?>;">
                                        <?php echo getOrderStatusText($order['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo date('M d, Y', strtotime($order['order_date'])); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>
