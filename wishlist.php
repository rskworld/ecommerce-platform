<?php
/*
 * E-commerce Platform - rskworld.in
 * Wishlist page and toggle handler. Author: Molla Samser (RSK World) | Year: 2026
 */
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

if (isset($_GET['toggle']) && isset($_GET['id'])) {
    toggleWishlist((int)$_GET['id']);
    $redirect = $_GET['redirect'] ?? 'products.php';
    header('Location: ' . $redirect);
    exit;
}

$items = getWishlistProducts();
$pageTitle = 'Wishlist';
require_once __DIR__ . '/includes/header.php';
?>

<?= renderBreadcrumb([['label' => 'Home', 'url' => 'index.php'], ['label' => 'Wishlist', 'url' => '']]) ?>

<h1 class="section-title"><i class="bi bi-heart"></i> My Wishlist</h1>

<?php if (empty($items)): ?>
<div class="empty-state">
    <div class="empty-icon"><i class="bi bi-heart"></i></div>
    <h3>Your wishlist is empty</h3>
    <p>Save items you like by clicking the heart on product cards.</p>
    <a href="products.php" class="btn btn-primary">Browse Products</a>
</div>
<?php else: ?>
<div class="row g-4">
    <?php foreach ($items as $p): ?>
    <div class="col-6 col-md-4 col-lg-3">
        <div class="card h-100 product-card">
            <div class="card-img-wrap position-relative">
                <?php if (!empty($p['image'])): ?>
                    <img src="uploads/<?= e($p['image']) ?>" class="card-img-top" alt="<?= e($p['name']) ?>">
                <?php else: ?>
                    <div class="w-100 h-100 d-flex align-items-center justify-content-center"><i class="bi bi-image text-muted" style="font-size:3rem"></i></div>
                <?php endif; ?>
                <a href="wishlist.php?toggle=1&id=<?= (int)$p['id'] ?>&redirect=<?= urlencode('wishlist.php') ?>" class="btn-wishlist active" title="Remove from wishlist"><i class="bi bi-heart-fill"></i></a>
            </div>
            <div class="card-body">
                <h6 class="card-title"><?= e($p['name']) ?></h6>
                <p class="price mb-2"><?= CURRENCY ?> <?= number_format($p['price'], 2) ?></p>
                <a href="product-detail.php?slug=<?= e($p['slug']) ?>" class="btn btn-sm btn-outline-primary me-1">View</a>
                <?php if ((int)$p['stock'] > 0): ?>
                <form action="cart.php" method="post" class="d-inline">
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>">
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit" class="btn btn-sm btn-primary">Add to Cart</button>
                </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
