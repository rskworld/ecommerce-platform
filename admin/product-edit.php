<?php
/*
 * E-commerce Platform - rskworld.in
 * Admin add/edit product with image upload.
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
    header('Location: products.php');
    exit;
}

$pdo = getDbConnection();
$categories = getCategories();
$id = (int)($_GET['id'] ?? 0);
$product = $id ? getProductById($id) : null;
$message = '';
$error = '';
$uploadDir = dirname(__DIR__) . '/uploads/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $name = trim($_POST['name'] ?? '');
    $categoryId = (int)($_POST['category_id'] ?? 0);
    $description = trim($_POST['description'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    $stock = (int)($_POST['stock'] ?? 0);
    $isActive = isset($_POST['is_active']) ? 1 : 0;
    $slug = slugify($name);
    if ($slug === '') $slug = 'product-' . time();

    if ($action === 'delete') {
        $delId = (int)($_POST['id'] ?? 0);
        if ($delId) {
            $pdo->prepare('DELETE FROM cart WHERE product_id = ?')->execute([$delId]);
            $pdo->prepare('DELETE FROM products WHERE id = ?')->execute([$delId]);
            $message = 'Product deleted.';
            redirect('products.php');
        }
    }

    if (!$name || !$categoryId || $price <= 0) {
        $error = 'Name, category and price are required.';
    } else {
        $imagePath = $product['image'] ?? null;
        if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                $imagePath = 'product_' . time() . '_' . uniqid() . '.' . $ext;
                move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $imagePath);
            }
        }
        if ($product) {
            $stmt = $pdo->prepare('UPDATE products SET category_id = ?, name = ?, slug = ?, description = ?, price = ?, stock = ?, is_active = ?, image = COALESCE(?, image) WHERE id = ?');
            $stmt->execute([$categoryId, $name, $slug, $description, $price, $stock, $isActive, $imagePath, $product['id']]);
            $message = 'Product updated.';
        } else {
            $stmt = $pdo->prepare('INSERT INTO products (category_id, name, slug, description, price, stock, is_active, image) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
            $stmt->execute([$categoryId, $name, $slug, $description, $price, $stock, $isActive, $imagePath]);
            $message = 'Product added.';
        }
        $product = $id ? getProductById($id) : getProductById($pdo->lastInsertId());
    }
}

$pageTitle = $product ? 'Edit Product' : 'Add Product';
require_once __DIR__ . '/../includes/header.php';
?>

<h1 class="h3 mb-4"><?= $product ? 'Edit' : 'Add' ?> Product</h1>
<?php if ($message): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

<form method="post" enctype="multipart/form-data">
    <input type="hidden" name="action" value="<?= $product ? 'edit' : 'add' ?>">
    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Name *</label>
                        <input type="text" name="name" class="form-control" value="<?= e($product['name'] ?? $_POST['name'] ?? '') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Category *</label>
                        <select name="category_id" class="form-select" required>
                            <?php foreach ($categories as $c): ?>
                            <option value="<?= (int)$c['id'] ?>" <?= ($product['category_id'] ?? '') == $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="4"><?= e($product['description'] ?? $_POST['description'] ?? '') ?></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Price (<?= CURRENCY ?>) *</label>
                            <input type="number" name="price" step="0.01" min="0" class="form-control" value="<?= e($product['price'] ?? $_POST['price'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Stock</label>
                            <input type="number" name="stock" min="0" class="form-control" value="<?= (int)($product['stock'] ?? $_POST['stock'] ?? 0) ?>">
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="form-check">
                            <input type="checkbox" name="is_active" class="form-check-input" id="isActive" value="1" <?= ($product['is_active'] ?? 1) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="isActive">Active (show on store)</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header">Image</div>
                <div class="card-body">
                    <?php if (!empty($product['image'])): ?>
                    <img src="../uploads/<?= e($product['image']) ?>" class="img-fluid rounded mb-2" alt="">
                    <?php endif; ?>
                    <input type="file" name="image" class="form-control" accept="image/*">
                    <p class="small text-muted mt-1">JPG, PNG, GIF, WebP. Leave empty to keep current.</p>
                </div>
            </div>
        </div>
    </div>
    <button type="submit" class="btn btn-primary"><?= $product ? 'Update' : 'Add' ?> Product</button>
    <a href="products.php" class="btn btn-outline-secondary">Cancel</a>
    <?php if ($product): ?>
    <button type="button" class="btn btn-danger float-end" data-bs-toggle="modal" data-bs-target="#deleteModal">Delete Product</button>
    <?php endif; ?>
</form>

<?php if ($product): ?>
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header"><h5 class="modal-title">Delete Product</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">Remove "<?= e($product['name']) ?>"? This cannot be undone.</div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form method="post" class="d-inline">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?= (int)$product['id'] ?>">
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<a href="products.php" class="btn btn-outline-primary mt-3">Back to Products</a>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
