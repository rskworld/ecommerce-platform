<?php
/*
 * E-commerce Platform - rskworld.in
 * Order confirmation after checkout.
 * Author: Molla Samser (Founder - RSK World)
 * Website: https://rskworld.in
 * Email: help@rskworld.in | support@rskworld.in
 * Phone: +91 93305 39277
 * Address: Nutanhat, Mongolkote, Purba Burdwan, West Bengal, India, 713147
 * Year: 2026
 */

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

$orderNumber = $_SESSION['last_order_number'] ?? null;
if (!$orderNumber) {
    redirect('index.php');
}
unset($_SESSION['last_order_number']);
$pageTitle = 'Order Success';
require_once __DIR__ . '/includes/header.php';
?>

<div class="card rounded-card text-center py-5 px-3">
    <i class="bi bi-check-circle-fill text-success" style="font-size:4rem"></i>
    <h1 class="h3 mt-3">Thank you for your order!</h1>
    <p class="text-muted mb-4">Your order number is <strong class="text-dark"><?= e($orderNumber) ?></strong>. We'll process it shortly.</p>
    <a href="my-orders.php" class="btn btn-outline-primary me-2">View Orders</a>
    <a href="products.php" class="btn btn-primary">Continue Shopping</a>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
