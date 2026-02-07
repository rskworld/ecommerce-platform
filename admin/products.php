<?php
/*
 * E-commerce Platform - rskworld.in
 * Admin product list and add/edit.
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

if (!USE_DATABASE) {
    require_once __DIR__ . '/../includes/demo-data.php';
    $products = getDemoProducts();
    $categories = getDemoCategories();
} else {
    $pdo = getDbConnection();
    $products = $pdo->query('SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON p.category_id = c.id ORDER BY p.id DESC')->fetchAll();
    $categories = getCategories();
}

$pageTitle = 'Manage Products';
require_once __DIR__ . '/../includes/header.php';
?>

<h1 class="h3 mb-4">Manage Products</h1>
<?php if (USE_DATABASE): ?><div class="mb-3"><a href="product-edit.php" class="btn btn-primary"><i class="bi bi-plus"></i> Add Product</a></div><?php endif; ?>
<div class="table-responsive">
    <table class="table table-striped">
        <thead><tr><th>ID</th><th>Image</th><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Active</th><th>Actions</th></tr></thead>
        <tbody>
            <?php foreach ($products as $p): ?>
            <tr>
                <td><?= (int)$p['id'] ?></td>
                <td><?php if (!empty($p['image'])): ?><img src="../uploads/<?= e($p['image']) ?>" alt="" style="width:40px;height:40px;object-fit:cover"><?php else: ?>—<?php endif; ?></td>
                <td><?= e($p['name']) ?></td>
                <td><?= e($p['category_name']) ?></td>
                <td><?= CURRENCY ?> <?= number_format($p['price'], 2) ?></td>
                <td><?= (int)$p['stock'] ?></td>
                <td><?= !empty($p['is_active']) ? 'Yes' : 'No' ?></td>
                <td><?php if (USE_DATABASE): ?><a href="product-edit.php?id=<?= (int)$p['id'] ?>" class="btn btn-sm btn-outline-primary">Edit</a><?php else: ?>—<?php endif; ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<a href="index.php" class="btn btn-outline-primary">Back to Dashboard</a>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
