<?php
/*
 * E-commerce Platform - rskworld.in
 * User order history.
 * Author: Molla Samser (Founder - RSK World)
 * Website: https://rskworld.in
 * Email: help@rskworld.in | support@rskworld.in
 * Phone: +91 93305 39277
 * Address: Nutanhat, Mongolkote, Purba Burdwan, West Bengal, India, 713147
 * Year: 2026
 */

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$orders = getUserOrders($_SESSION['user_id']);
$pageTitle = 'My Orders';
require_once __DIR__ . '/includes/header.php';
?>

<?= renderBreadcrumb([['label' => 'Home', 'url' => 'index.php'], ['label' => 'My Account', 'url' => 'profile.php'], ['label' => 'My Orders', 'url' => '']]) ?>

<h1 class="section-title"><i class="bi bi-bag"></i> My Orders</h1>
<?php if (empty($orders)): ?>
<div class="empty-state">
    <div class="empty-icon"><i class="bi bi-bag-x"></i></div>
    <h3>No orders yet</h3>
    <p>When you place an order, it will appear here.</p>
    <a href="products.php" class="btn btn-primary">Browse Products</a>
</div>
<?php else: ?>
<div class="card rounded-card overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
        <thead><tr><th>Order #</th><th>Total</th><th>Status</th><th>Date</th><th></th></tr></thead>
        <tbody>
            <?php foreach ($orders as $o): ?>
            <tr>
                <td><?= e($o['order_number']) ?></td>
                <td><?= CURRENCY ?> <?= number_format($o['total'], 2) ?></td>
                <td><span class="badge bg-secondary"><?= e($o['status']) ?></span></td>
                <td><?= date('M j, Y H:i', strtotime($o['created_at'])) ?></td>
                <td><a href="order-detail.php?id=<?= (int)$o['id'] ?>" class="btn btn-sm btn-outline-primary">View</a></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    </div>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
