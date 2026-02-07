<?php
/*
 * E-commerce Platform - rskworld.in | Product detail. Author: Molla Samser (RSK World) | Year: 2026
 */
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

$slug = $_GET['slug'] ?? '';
$product = $slug ? getProductBySlug($slug) : null;
if (!$product) {
    header('Location: products.php');
    exit;
}
addRecentlyViewed($product['id']);
$related = getRelatedProducts($product, 4);
$recentlyViewed = getRecentlyViewed(4);
$recentlyViewed = array_filter($recentlyViewed, function ($r) use ($product) { return (int)$r['id'] !== (int)$product['id']; });
$recentlyViewed = array_slice($recentlyViewed, 0, 4);

$pageTitle = $product['name'];
$breadcrumb = [
    ['label' => 'Home', 'url' => 'index.php'],
    ['label' => 'Products', 'url' => 'products.php'],
    ['label' => $product['name'], 'url' => '']
];
require_once __DIR__ . '/includes/header.php';
?>

<?= renderBreadcrumb($breadcrumb) ?>

<div class="row mb-5">
    <div class="col-md-5 mb-4">
        <div class="pd-image-wrap">
            <?php if (!empty($product['image'])): ?>
                <img src="uploads/<?= e($product['image']) ?>" class="img-fluid" alt="<?= e($product['name']) ?>">
            <?php else: ?>
                <i class="bi bi-image text-muted" style="font-size:5rem"></i>
            <?php endif; ?>
        </div>
    </div>
    <div class="col-md-7 pd-info">
        <span class="badge bg-light text-dark mb-2"><?= e($product['category_name']) ?></span>
        <h1 class="pd-title"><?= e($product['name']) ?></h1>
        <p class="pd-price"><?= CURRENCY ?> <?= number_format($product['price'], 2) ?></p>
        <div class="pd-meta">
            <span class="stock-badge <?= (int)$product['stock'] > 0 ? 'in' : 'out' ?>">
                <?= (int)$product['stock'] > 0 ? (int)$product['stock'] . ' in stock' : 'Out of stock' ?>
            </span>
        </div>
        <p class="text-muted mb-4"><?= nl2br(e($product['description'] ?? '')) ?></p>
        <?php if ((int)$product['stock'] <= 0): ?>
        <p class="text-danger mb-3">Currently unavailable.</p>
        <a href="products.php" class="btn btn-outline-primary">Back to Products</a>
        <?php else: ?>
        <form action="cart.php" method="post" class="d-flex align-items-center gap-2 flex-wrap add-to-cart-form">
            <input type="hidden" name="action" value="add">
            <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
            <label class="d-flex align-items-center gap-2">
                <span class="small text-muted">Qty</span>
                <input type="number" name="quantity" value="1" min="1" max="<?= (int)$product['stock'] ?>" class="form-control" style="width:80px">
            </label>
            <button type="submit" class="btn btn-primary">Add to Cart</button>
            <a href="wishlist.php?toggle=1&id=<?= (int)$product['id'] ?>&redirect=<?= urlencode('product-detail.php?slug=' . $product['slug']) ?>" class="btn btn-outline-secondary">
                <i class="bi bi-heart<?= isInWishlist($product['id']) ? '-fill' : '' ?>"></i> <?= isInWishlist($product['id']) ? 'Saved' : 'Save' ?>
            </a>
            <a href="products.php" class="btn btn-outline-secondary">Back to Products</a>
        </form>
        <?php endif; ?>
    </div>
</div>

<?php if (!empty($related)): ?>
<section class="mb-5">
    <h2 class="section-title"><i class="bi bi-grid"></i> Related Products</h2>
    <div class="row g-4">
        <?php foreach ($related as $p): ?>
        <div class="col-6 col-md-3">
            <?php include __DIR__ . '/includes/product-card.php'; ?>
        </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<?php if (!empty($recentlyViewed)): ?>
<section>
    <h2 class="section-title"><i class="bi bi-clock-history"></i> Recently Viewed</h2>
    <div class="related-grid">
        <?php foreach ($recentlyViewed as $p): ?>
        <a href="product-detail.php?slug=<?= e($p['slug']) ?>" class="related-item">
            <div class="rel-img">
                <?php if (!empty($p['image'])): ?><img src="uploads/<?= e($p['image']) ?>" alt=""><?php else: ?><i class="bi bi-image"></i><?php endif; ?>
            </div>
            <div class="rel-body">
                <div class="rel-name"><?= e($p['name']) ?></div>
                <div class="rel-price"><?= CURRENCY ?> <?= number_format($p['price'], 2) ?></div>
            </div>
        </a>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
