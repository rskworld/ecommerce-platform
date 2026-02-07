<?php
/*
 * E-commerce Platform - rskworld.in
 * Admin order detail and status update.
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

$id = (int)($_GET['id'] ?? 0);
$order = $id ? getOrderById($id) : null;
if (!$order) {
    header('Location: orders.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['status'])) {
    $newStatus = $_POST['status'];
    $allowed = ['pending', 'paid', 'shipped', 'delivered', 'cancelled'];
    if (in_array($newStatus, $allowed)) {
        if (!USE_DATABASE) {
            foreach ($_SESSION['demo_orders'] ?? [] as $i => $o) {
                if ((int)$o['id'] === (int)$order['id']) {
                    $_SESSION['demo_orders'][$i]['status'] = $newStatus;
                    break;
                }
            }
        } else {
            $pdo = getDbConnection();
            $pdo->prepare('UPDATE orders SET status = ? WHERE id = ?')->execute([$newStatus, $order['id']]);
        }
        $order['status'] = $newStatus;
    }
}

$items = getOrderItems($order['id']);
$pageTitle = 'Order ' . $order['order_number'];
require_once __DIR__ . '/../includes/header.php';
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
        <div class="card mb-4">
            <div class="card-header">Update Status</div>
            <div class="card-body">
                <form method="post">
                    <select name="status" class="form-select mb-2">
                        <?php foreach (['pending', 'paid', 'shipped', 'delivered', 'cancelled'] as $s): ?>
                        <option value="<?= e($s) ?>" <?= $order['status'] === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="btn btn-primary">Update Status</button>
                </form>
            </div>
        </div>
        <div class="card">
            <div class="card-header">Shipping</div>
            <div class="card-body small">
                <p class="mb-1"><strong><?= e($order['shipping_name']) ?></strong></p>
                <p class="mb-1"><?= e($order['shipping_email']) ?></p>
                <p class="mb-1"><?= e($order['shipping_phone']) ?></p>
                <p class="mb-0"><?= nl2br(e($order['shipping_address'] ?? '')) ?></p>
            </div>
        </div>
    </div>
</div>
<a href="orders.php" class="btn btn-outline-primary mt-3">Back to Orders</a>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
