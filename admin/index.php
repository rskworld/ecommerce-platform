<?php
/*
 * E-commerce Platform - rskworld.in
 * Admin dashboard home.
 * Author: Molla Samser (Founder - RSK World)
 * Website: https://rskworld.in
 * Email: help@rskworld.in | support@rskworld.in
 * Phone: +91 93305 39277
 * Address: Nutanhat, Mongolkote, Purba Burdwan, West Bengal, India, 713147
 * Year: 2026
 */

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

if (!isLoggedIn() || !isAdmin()) {
    header('Location: login.php');
    exit;
}

if (!USE_DATABASE) {
    require_once __DIR__ . '/../includes/demo-data.php';
    $demoOrders = $_SESSION['demo_orders'] ?? [];
    $ordersCount = count($demoOrders);
    $productsCount = count(getDemoProducts());
    $usersCount = 2;
    $recentOrders = array_slice(array_reverse($demoOrders), 0, 5);
    foreach ($recentOrders as &$o) { $o['user_name'] = $o['shipping_name'] ?? 'Guest'; }
} else {
    $pdo = getDbConnection();
    $ordersCount = $pdo->query('SELECT COUNT(*) FROM orders')->fetchColumn();
    $productsCount = $pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();
    $usersCount = $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
    $recentOrders = $pdo->query('SELECT o.*, u.name AS user_name FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC LIMIT 5')->fetchAll();
}

$pageTitle = 'Admin Dashboard';
require_once __DIR__ . '/../includes/header.php';
?>

<h1 class="h3 mb-4">Admin Dashboard</h1>
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <a href="orders.php" class="text-decoration-none">
            <div class="card bg-primary text-white hover-shadow">
                <div class="card-body">
                    <h5 class="card-title">Orders</h5>
                    <p class="display-6 mb-0"><?= (int)$ordersCount ?></p>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="products.php" class="text-decoration-none">
            <div class="card bg-success text-white hover-shadow">
                <div class="card-body">
                    <h5 class="card-title">Products</h5>
                    <p class="display-6 mb-0"><?= (int)$productsCount ?></p>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="users.php" class="text-decoration-none">
            <div class="card bg-info text-white hover-shadow">
                <div class="card-body">
                    <h5 class="card-title">Users</h5>
                    <p class="display-6 mb-0"><?= (int)$usersCount ?></p>
                </div>
            </div>
        </a>
    </div>
</div>
<div class="mb-4">
    <?php if (!USE_DATABASE): ?><p class="text-muted small">Demo mode: data is not saved to database. Set USE_DATABASE to true in config.php to use MySQL.</p><?php endif; ?>
    <a href="categories.php" class="btn btn-outline-secondary"><i class="bi bi-tags"></i> Categories</a>
    <?php if (USE_DATABASE): ?><a href="product-edit.php" class="btn btn-outline-secondary"><i class="bi bi-plus"></i> Add Product</a><?php endif; ?>
</div>
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Recent Orders</span>
        <a href="orders.php" class="btn btn-sm btn-primary">View All</a>
    </div>
    <div class="table-responsive">
        <table class="table table-striped mb-0">
            <thead><tr><th>Order #</th><th>Customer</th><th>Total</th><th>Status</th><th>Date</th></tr></thead>
            <tbody>
                <?php foreach ($recentOrders as $o): ?>
                <tr>
                    <td><?= e($o['order_number']) ?></td>
                    <td><?= e($o['user_name']) ?></td>
                    <td><?= CURRENCY ?> <?= number_format($o['total'], 2) ?></td>
                    <td><span class="badge bg-secondary"><?= e($o['status']) ?></span></td>
                    <td><?= date('M j, Y', strtotime($o['created_at'] ?? 'now')) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<p class="small text-muted mt-3">E-commerce Platform by RSK World | Author: Molla Samser | <?= RSK_YEAR ?></p>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
