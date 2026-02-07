<?php
/*
 * E-commerce Platform - rskworld.in
 * Admin orders list.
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
    $orders = array_reverse($_SESSION['demo_orders'] ?? []);
    foreach ($orders as &$o) { $o['user_name'] = $o['shipping_name'] ?? 'Guest'; }
} else {
    $pdo = getDbConnection();
    $orders = $pdo->query('SELECT o.*, u.name AS user_name FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC')->fetchAll();
}

$pageTitle = 'Orders';
require_once __DIR__ . '/../includes/header.php';
?>

<h1 class="h3 mb-4">Orders</h1>
<div class="table-responsive">
    <table class="table table-striped">
        <thead><tr><th>Order #</th><th>Customer</th><th>Total</th><th>Status</th><th>Date</th></tr></thead>
        <tbody>
            <?php foreach ($orders as $o): ?>
            <tr>
                <td><a href="order-detail.php?id=<?= (int)$o['id'] ?>"><?= e($o['order_number']) ?></a></td>
                <td><?= e($o['user_name']) ?></td>
                <td><?= CURRENCY ?> <?= number_format($o['total'], 2) ?></td>
                <td><span class="badge bg-secondary"><?= e($o['status']) ?></span></td>
                <td><?= date('M j, Y H:i', strtotime($o['created_at'] ?? 'now')) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<a href="index.php" class="btn btn-outline-primary">Back to Dashboard</a>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
