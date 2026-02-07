<?php
/* Product card partial. $p = product, $showWishlist = true, $showBadges = true. Author: Molla Samser (RSK World) | Year: 2026 */
$showWishlist = $showWishlist ?? true;
$showBadges = $showBadges ?? true;
$isOut = (int)($p['stock'] ?? 0) <= 0;
?>
<div class="card h-100 product-card">
    <div class="card-img-wrap position-relative">
        <?php if (!empty($p['image'])): ?>
            <img src="uploads/<?= e($p['image']) ?>" class="card-img-top" alt="<?= e($p['name']) ?>" loading="lazy">
        <?php else: ?>
            <div class="w-100 h-100 d-flex align-items-center justify-content-center"><i class="bi bi-image text-muted" style="font-size:3rem"></i></div>
        <?php endif; ?>
        <?php if ($showBadges): ?>
        <div class="product-badges">
            <?php if ($isOut): ?><span class="product-badge out">Out of stock</span><?php endif; ?>
        </div>
        <?php endif; ?>
        <?php if ($showWishlist): ?>
        <a href="wishlist.php?toggle=1&id=<?= (int)$p['id'] ?>&redirect=<?= urlencode(basename($_SERVER['PHP_SELF'] ?? '') . '?' . ($_SERVER['QUERY_STRING'] ?? '')) ?>" class="btn-wishlist <?= isInWishlist($p['id']) ? 'active' : '' ?>" title="<?= isInWishlist($p['id']) ? 'Remove from wishlist' : 'Add to wishlist' ?>"><i class="bi bi-heart<?= isInWishlist($p['id']) ? '-fill' : '' ?>"></i></a>
        <?php endif; ?>
    </div>
    <div class="card-body">
        <?php if (!empty($p['category_name'])): ?><span class="badge bg-light text-dark mb-1"><?= e($p['category_name']) ?></span><?php endif; ?>
        <h6 class="card-title"><?= e($p['name']) ?></h6>
        <p class="price mb-2"><?= CURRENCY ?> <?= number_format($p['price'], 2) ?></p>
        <a href="product-detail.php?slug=<?= e($p['slug']) ?>" class="btn btn-sm btn-outline-primary me-1">View</a>
        <?php if (!$isOut): ?>
        <form action="cart.php" method="post" class="d-inline add-to-cart-form">
            <input type="hidden" name="action" value="add">
            <input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>">
            <input type="hidden" name="quantity" value="1">
            <button type="submit" class="btn btn-sm btn-primary">Add to Cart</button>
        </form>
        <?php endif; ?>
    </div>
</div>
