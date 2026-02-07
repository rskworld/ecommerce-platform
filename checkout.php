<?php
/*
 * E-commerce Platform - rskworld.in
 * Checkout and payment (demo + optional gateway).
 * Author: Molla Samser (Founder - RSK World)
 * Website: https://rskworld.in
 * Email: help@rskworld.in | support@rskworld.in
 * Phone: +91 93305 39277
 * Address: Nutanhat, Mongolkote, Purba Burdwan, West Bengal, India, 713147
 * Year: 2026
 */

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/cart-handler.php';

$cartItems = getCartItems();
$total = getCartTotal();

if (empty($cartItems)) {
    redirect('cart.php');
}
if (!isLoggedIn()) {
    $_SESSION['redirect_after_login'] = 'checkout.php';
    redirect('login.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    if (!$name || !$email || !$address) {
        $checkoutError = 'Please fill name, email and address.';
    } else {
        if (!USE_DATABASE) {
            $userId = $_SESSION['user_id'];
            $orderNumber = generateOrderNumber();
            if (!isset($_SESSION['demo_orders'])) $_SESSION['demo_orders'] = [];
            if (!isset($_SESSION['demo_order_items'])) $_SESSION['demo_order_items'] = [];
            $orderId = empty($_SESSION['demo_orders']) ? 1 : max(array_column($_SESSION['demo_orders'], 'id')) + 1;
            $order = [
                'id' => $orderId, 'user_id' => $userId, 'order_number' => $orderNumber, 'total' => $total,
                'status' => 'pending', 'shipping_name' => $name, 'shipping_email' => $email,
                'shipping_phone' => $phone, 'shipping_address' => $address, 'created_at' => date('Y-m-d H:i:s'),
            ];
            $_SESSION['demo_orders'][] = $order;
            $items = [];
            foreach ($cartItems as $item) {
                $items[] = ['product_name' => $item['name'], 'price' => $item['price'], 'quantity' => $item['quantity']];
            }
            $_SESSION['demo_order_items'][$orderId] = $items;
            clearCart();
            $_SESSION['last_order_number'] = $orderNumber;
            redirect('order-success.php');
        }
        $pdo = getDbConnection();
        $userId = $_SESSION['user_id'];
        $orderNumber = generateOrderNumber();
        $stmt = $pdo->prepare('INSERT INTO orders (user_id, order_number, total, status, payment_method, shipping_name, shipping_email, shipping_phone, shipping_address) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([$userId, $orderNumber, $total, 'pending', PAYMENT_MODE === 'demo' ? 'demo' : 'gateway', $name, $email, $phone, $address]);
        $orderId = $pdo->lastInsertId();
        foreach ($cartItems as $item) {
            $ins = $pdo->prepare('INSERT INTO order_items (order_id, product_id, product_name, price, quantity) VALUES (?, ?, ?, ?, ?)');
            $ins->execute([$orderId, $item['product_id'], $item['name'], $item['price'], $item['quantity']]);
            $pdo->prepare('UPDATE products SET stock = stock - ? WHERE id = ?')->execute([$item['quantity'], $item['product_id']]);
        }
        clearCart();
        $_SESSION['last_order_number'] = $orderNumber;
        redirect('order-success.php');
    }
}

$pageTitle = 'Checkout';
$breadcrumb = [['label' => 'Home', 'url' => 'index.php'], ['label' => 'Cart', 'url' => 'cart.php'], ['label' => 'Checkout', 'url' => '']];
$user = null;
if (isLoggedIn()) {
    if (!USE_DATABASE) {
        $user = $_SESSION['demo_profile'] ?? ['name' => $_SESSION['user_name'] ?? '', 'email' => '', 'phone' => '', 'address' => ''];
    } else {
        $pdo = getDbConnection();
        $stmt = $pdo->prepare('SELECT name, email, phone, address FROM users WHERE id = ?');
        $stmt->execute([$_SESSION['user_id']]);
        $user = $stmt->fetch();
    }
}
require_once __DIR__ . '/includes/header.php';
?>

<?= renderBreadcrumb($breadcrumb) ?>

<h1 class="section-title"><i class="bi bi-credit-card"></i> Checkout</h1>

<?php if (!empty($checkoutError)): ?>
<div class="alert alert-danger"><?= e($checkoutError) ?></div>
<?php endif; ?>

<div class="row">
    <div class="col-lg-8">
        <form method="post" action="checkout.php">
            <div class="card rounded-card mb-4">
                <div class="card-header bg-transparent border-bottom"><strong>Shipping Details</strong></div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Name *</label>
                        <input type="text" name="name" class="form-control" value="<?= e($user['name'] ?? $_POST['name'] ?? '') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email *</label>
                        <input type="email" name="email" class="form-control" value="<?= e($user['email'] ?? $_POST['email'] ?? '') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Phone</label>
                        <input type="text" name="phone" class="form-control" value="<?= e($user['phone'] ?? $_POST['phone'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Address *</label>
                        <textarea name="address" class="form-control" rows="3" required><?= e($user['address'] ?? $_POST['address'] ?? '') ?></textarea>
                    </div>
                </div>
            </div>
            <input type="hidden" name="payment_mode" value="<?= e(PAYMENT_MODE) ?>">
            <button type="submit" class="btn btn-primary btn-lg">Place Order (<?= CURRENCY ?> <?= number_format($total, 2) ?>)</button>
        </form>
    </div>
    <div class="col-lg-4">
        <div class="summary-card">
            <h6 class="mb-3">Order Summary</h6>
            <div class="card-body">
                <ul class="list-unstyled mb-0">
                    <?php foreach ($cartItems as $item): ?>
                    <li class="d-flex justify-content-between py-2 border-bottom">
                        <span><?= e($item['name']) ?> x <?= (int)$item['quantity'] ?></span>
                        <span><?= CURRENCY ?> <?= number_format($item['price'] * $item['quantity'], 2) ?></span>
                    </li>
                    <?php endforeach; ?>
                </ul>
                <p class="fw-bold mt-3 mb-0">Total: <?= CURRENCY ?> <?= number_format($total, 2) ?></p>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
