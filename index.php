<?php
/*
 * E-commerce Platform - rskworld.in | Home. Author: Molla Samser (RSK World) | Year: 2026
 */
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Home';
$categories = getCategories();
$featuredProducts = getProducts(null, 8);

require_once __DIR__ . '/includes/header.php';
?>

<div class="hero-section text-center">
    <h1>Welcome to <?= e(SITE_NAME) ?></h1>
    <p class="lead">Shop the latest products. Secure checkout, fast delivery.</p>
    <a href="products.php" class="btn btn-light btn-lg">Browse Products <i class="bi bi-arrow-right ms-1"></i></a>
</div>

<section class="mb-5">
    <h2 class="section-title"><i class="bi bi-grid"></i> Shop by Category</h2>
    <div class="row g-3">
        <?php foreach ($categories as $cat): ?>
        <div class="col-md-4">
            <a href="products.php?category=<?= (int)$cat['id'] ?>" class="cat-card">
                <div class="cat-icon"><i class="bi bi-tag"></i></div>
                <h5><?= e($cat['name']) ?></h5>
                <p><?= e($cat['description'] ?? '') ?></p>
            </a>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="mb-5">
    <h2 class="section-title"><i class="bi bi-star"></i> Featured Products</h2>
    <div class="row g-4">
        <?php foreach ($featuredProducts as $p): ?>
        <div class="col-6 col-md-4 col-lg-3">
            <?php include __DIR__ . '/includes/product-card.php'; ?>
        </div>
        <?php endforeach; ?>
    </div>
    <div class="text-center mt-4">
        <a href="products.php" class="btn btn-outline-primary">View All Products</a>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
