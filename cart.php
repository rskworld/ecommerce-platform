<?php
/*
 * E-commerce Platform - rskworld.in | Cart. Author: Molla Samser (RSK World) | Year: 2026
 */
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/cart-handler.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'add') {
        $pid = (int)($_POST['product_id'] ?? 0);
        $qty = max(1, (int)($_POST['quantity'] ?? 1));
        if ($pid) addToCart($pid, $qty);
        redirect('cart.php');
    }
    if ($action === 'update') {
        $cartId = $_POST['cart_id'] ?? '';
        $qty = (int)($_POST['quantity'] ?? 1);
        if ($cartId !== '') updateCartQuantity($cartId, $qty);
        redirect('cart.php');
    }
    if ($action === 'remove') {
        $cartId = $_POST['cart_id'] ?? '';
        if ($cartId !== '') removeFromCart($cartId);
        redirect('cart.php');
    }
}

$cartItems = getCartItems();
$total = getCartTotal();
$pageTitle = 'Cart';
require_once __DIR__ . '/includes/header.php';
?>

<?= renderBreadcrumb([['label' => 'Home', 'url' => 'index.php'], ['label' => 'Cart', 'url' => '']]) ?>

<h1 class="section-title"><i class="bi bi-cart3"></i> Shopping Cart</h1>

<?php if (empty($cartItems)): ?>
<div class="empty-state">
    <div class="empty-icon"><i class="bi bi-cart-x"></i></div>
    <h3>Your cart is empty</h3>
    <p>Add items from the store to get started.</p>
    <a href="products.php" class="btn btn-primary">Continue Shopping</a>
</div>
<?php else: ?>
<div class="row">
    <div class="col-lg-8">
        <div class="card rounded-card overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover mb-0 cart-table">
                    <thead class="table-light">
                        <tr><th>Product</th><th>Price</th><th>Quantity</th><th>Subtotal</th><th width="80"></th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cartItems as $item): ?>
                        <tr class="cart-row">
                            <td><strong><?= e($item['name']) ?></strong></td>
                            <td><?= CURRENCY ?> <?= number_format($item['price'], 2) ?></td>
                            <td>
                                <form action="cart.php" method="post" class="d-inline-flex align-items-center gap-1">
                                    <input type="hidden" name="action" value="update">
                                    <input type="hidden" name="cart_id" value="<?= e($item['cart_id']) ?>">
                                    <input type="number" name="quantity" value="<?= (int)$item['quantity'] ?>" min="1" max="<?= (int)$item['stock'] ?>" class="form-control form-control-sm">
                                    <button type="submit" class="btn btn-sm btn-outline-secondary">Update</button>
                                </form>
                            </td>
                            <td><strong><?= CURRENCY ?> <?= number_format($item['price'] * $item['quantity'], 2) ?></strong></td>
                            <td>
                                <form action="cart.php" method="post" class="d-inline" onsubmit="return confirm('Remove this item?');">
                                    <input type="hidden" name="action" value="remove">
                                    <input type="hidden" name="cart_id" value="<?= e($item['cart_id']) ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Remove"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-4 mt-4 mt-lg-0">
        <div class="summary-card">
            <h6 class="mb-3">Order Summary</h6>
            <p class="d-flex justify-content-between mb-2"><span>Items (<?= count($cartItems) ?>)</span><span><?= CURRENCY ?> <?= number_format($total, 2) ?></span></p>
            <hr>
            <p class="d-flex justify-content-between fw-bold fs-5 mb-0"><span>Total</span><span class="text-primary"><?= CURRENCY ?> <?= number_format($total, 2) ?></span></p>
            <a href="checkout.php" class="btn btn-primary w-100 mt-3">Proceed to Checkout</a>
            <a href="products.php" class="btn btn-outline-secondary w-100 mt-2">Continue Shopping</a>
        </div>
    </div>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
