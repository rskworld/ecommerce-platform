<?php
/*
 * E-commerce Platform - rskworld.in
 * Single order detail (user view).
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

$id = (int)($_GET['id'] ?? 0);
$order = $id ? getOrderById($id, $_SESSION['user_id']) : null;
if (!$order) {
    redirect('my-orders.php');
}
$items = getOrderItems($order['id']);
$pageTitle = 'Order ' . $order['order_number'];
require_once __DIR__ . '/includes/header.php';
?>

<h1 class="h3 mb-4">Order <?= e($order['order_number']) ?></h1>
<div class="row">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header">Items</div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead><tr><th>Product</th><th>Price</th><th>Qty</th><th>Subtotal</th></tr></thead>
                    <tbody>
                        <?php foreach ($items as $item): ?>
                        <tr>
                            <td><?= e($item['product_name']) ?></td>
                            <td><?= CURRENCY ?> <?= number_format($item['price'], 2) ?></td>
                            <td><?= (int)$item['quantity'] ?></td>
                            <td><?= CURRENCY ?> <?= number_format($item['price'] * $item['quantity'], 2) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="card-footer text-end"><strong>Total: <?= CURRENCY ?> <?= number_format($order['total'], 2) ?></strong></div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">Status & Shipping</div>
            <div class="card-body">
                <p class="mb-2"><strong>Status:</strong> <span class="badge bg-secondary"><?= e($order['status']) ?></span></p>
                <p class="mb-1"><strong>Shipping to:</strong></p>
                <p class="text-muted small mb-0"><?= e($order['shipping_name']) ?><br><?= e($order['shipping_email']) ?><br><?= e($order['shipping_phone']) ?><br><?= nl2br(e($order['shipping_address'] ?? '')) ?></p>
            </div>
        </div>
    </div>
</div>
<a href="my-orders.php" class="btn btn-outline-primary mt-3">Back to My Orders</a>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
