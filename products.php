<?php
/*
 * E-commerce Platform - rskworld.in
 * Product catalog with search, sort, pagination.
 * Author: Molla Samser (Founder - RSK World)
 * Website: https://rskworld.in
 * Email: help@rskworld.in | support@rskworld.in
 * Phone: +91 93305 39277
 * Address: Nutanhat, Mongolkote, Purba Burdwan, West Bengal, India, 713147
 * Year: 2026
 */

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Products';
$categoryId = isset($_GET['category']) ? (int)$_GET['category'] : null;
$search = isset($_GET['q']) ? trim($_GET['q']) : null;
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'newest';
if (!in_array($sort, ['newest', 'price_asc', 'price_desc', 'name'])) $sort = 'newest';
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 9;
$offset = ($page - 1) * $perPage;

$categories = getCategories();
$products = getProducts($categoryId, $perPage, $search, $sort, $offset);
$totalProducts = getProductsCount($categoryId, $search);
$totalPages = max(1, (int)ceil($totalProducts / $perPage));

$breadcrumb = [['label' => 'Home', 'url' => 'index.php'], ['label' => 'Products', 'url' => '']];
if ($categoryId) {
    $cat = getCategoryById($categoryId);
    $breadcrumb = [['label' => 'Home', 'url' => 'index.php'], ['label' => 'Products', 'url' => 'products.php'], ['label' => $cat ? $cat['name'] : 'Category', 'url' => '']];
}
require_once __DIR__ . '/includes/header.php';
?>

<?= renderBreadcrumb($breadcrumb) ?>

<h1 class="section-title"><i class="bi bi-grid-3x3-gap"></i> Product Catalog</h1>

<div class="row mb-4">
    <div class="col-lg-3 mb-4">
        <div class="card rounded-card p-3">
            <h6 class="fw-600 mb-3">Categories</h6>
            <div class="list-group list-group-flush">
                <a href="products.php<?= $search ? '?q=' . e(urlencode($search)) . '&sort=' . e($sort) : '' ?>" class="list-group-item list-group-item-action border-0 px-0 <?= !$categoryId ? 'active' : '' ?>">All</a>
                <?php foreach ($categories as $c): ?>
                <a href="products.php?category=<?= (int)$c['id'] ?><?= $search ? '&q=' . e(urlencode($search)) : '' ?>&sort=<?= e($sort) ?>" class="list-group-item list-group-item-action border-0 px-0 <?= $categoryId == $c['id'] ? 'active' : '' ?>"><?= e($c['name']) ?></a>
                <?php endforeach; ?>
            </div>
        </div>
        <form action="products.php" method="get" class="mt-3">
            <?php if ($categoryId): ?><input type="hidden" name="category" value="<?= $categoryId ?>"><?php endif; ?>
            <input type="hidden" name="sort" value="<?= e($sort) ?>">
            <div class="input-group">
                <input type="text" name="q" class="form-control" placeholder="Search products..." value="<?= e($search ?? '') ?>">
                <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i></button>
            </div>
        </form>
    </div>
    <div class="col-lg-9">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
            <p class="text-muted mb-0"><?= $totalProducts ?> product(s)</p>
            <form action="products.php" method="get" class="d-inline">
                <?php if ($categoryId): ?><input type="hidden" name="category" value="<?= $categoryId ?>"><?php endif; ?>
                <?php if ($search !== null && $search !== ''): ?><input type="hidden" name="q" value="<?= e($search) ?>"><?php endif; ?>
                <select name="sort" class="form-select form-select-sm w-auto d-inline-block" onchange="this.form.submit()">
                    <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>Newest</option>
                    <option value="price_asc" <?= $sort === 'price_asc' ? 'selected' : '' ?>>Price: Low to High</option>
                    <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Price: High to Low</option>
                    <option value="name" <?= $sort === 'name' ? 'selected' : '' ?>>Name A-Z</option>
                </select>
            </form>
        </div>
        <div class="row g-4">
            <?php foreach ($products as $p): ?>
            <div class="col-sm-6 col-md-4">
                <?php include __DIR__ . '/includes/product-card.php'; ?>
            </div>
            <?php endforeach; ?>
        </div>
        <?php if (empty($products)): ?>
        <div class="empty-state">
            <div class="empty-icon"><i class="bi bi-search"></i></div>
            <h3>No products found</h3>
            <p>Try a different search or category.</p>
            <a href="products.php" class="btn btn-primary">View All</a>
        </div>
        <?php endif; ?>
        <?php if ($totalPages > 1): ?>
        <nav class="mt-4">
            <ul class="pagination justify-content-center">
                <?php
                $query = http_build_query(array_filter(['category' => $categoryId ?: null, 'q' => $search ?: null, 'sort' => $sort !== 'newest' ? $sort : null]));
                $baseUrl = 'products.php' . ($query ? '?' . $query : '');
                $baseUrl .= (strpos($baseUrl, '?') !== false ? '&' : '?') . 'page=';
                ?>
                <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>"><a class="page-link" href="<?= $baseUrl . ($page - 1) ?>">Previous</a></li>
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <li class="page-item <?= $i === $page ? 'active' : '' ?>"><a class="page-link" href="<?= $baseUrl . $i ?>"><?= $i ?></a></li>
                <?php endfor; ?>
                <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>"><a class="page-link" href="<?= $baseUrl . ($page + 1) ?>">Next</a></li>
            </ul>
        </nav>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
