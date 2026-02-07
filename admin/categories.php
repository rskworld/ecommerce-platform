<?php
/*
 * E-commerce Platform - rskworld.in
 * Admin categories CRUD.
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

$message = '';
$error = '';

if (!USE_DATABASE) {
    require_once __DIR__ . '/../includes/demo-data.php';
    $categories = array_map(function ($c) {
        $c['product_count'] = count(array_filter(getDemoProducts(), function ($p) use ($c) { return (int)$p['category_id'] === (int)$c['id']; }));
        return $c;
    }, getDemoCategories());
} else {
    $pdo = getDbConnection();
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'add') {
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $slug = slugify($name);
        if (!$name) {
            $error = 'Category name required.';
        } else {
            $stmt = $pdo->prepare('INSERT INTO categories (name, slug, description) VALUES (?, ?, ?)');
            $stmt->execute([$name, $slug, $description]);
            $message = 'Category added.';
        }
    } elseif ($action === 'edit') {
        $id = (int)($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $slug = slugify($name);
        if (!$name || !$id) {
            $error = 'Invalid data.';
        } else {
            $stmt = $pdo->prepare('UPDATE categories SET name = ?, slug = ?, description = ? WHERE id = ?');
            $stmt->execute([$name, $slug, $description, $id]);
            $message = 'Category updated.';
        }
    } elseif ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id) {
            $stmt = $pdo->prepare('SELECT COUNT(*) FROM products WHERE category_id = ?');
            $stmt->execute([$id]);
            if ($stmt->fetchColumn() > 0) {
                $error = 'Cannot delete: category has products.';
            } else {
                $pdo->prepare('DELETE FROM categories WHERE id = ?')->execute([$id]);
                $message = 'Category deleted.';
            }
        }
    }
}

    $categories = $pdo->query('SELECT c.*, (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id) AS product_count FROM categories c ORDER BY c.name')->fetchAll();
}
$pageTitle = 'Categories';
require_once __DIR__ . '/../includes/header.php';
?>

<h1 class="h3 mb-4">Manage Categories</h1>
<?php if ($message): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

<?php if (!USE_DATABASE): ?><p class="text-muted small">Demo mode: categories are read-only.</p><?php endif; ?>
<div class="mb-4">
    <?php if (USE_DATABASE): ?><button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal"><i class="bi bi-plus"></i> Add Category</button><?php endif; ?>
</div>
<div class="table-responsive">
    <table class="table table-striped">
        <thead><tr><th>ID</th><th>Name</th><th>Slug</th><th>Products</th><th>Actions</th></tr></thead>
        <tbody>
            <?php foreach ($categories as $c): ?>
            <tr>
                <td><?= (int)$c['id'] ?></td>
                <td><?= e($c['name']) ?></td>
                <td><?= e($c['slug']) ?></td>
                <td><?= (int)$c['product_count'] ?></td>
                <td>
                    <?php if (USE_DATABASE): ?>
                    <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editModal" data-id="<?= (int)$c['id'] ?>" data-name="<?= e($c['name']) ?>" data-desc="<?= e($c['description'] ?? '') ?>">Edit</button>
                    <?php if ((int)$c['product_count'] === 0): ?>
                    <form method="post" class="d-inline" onsubmit="return confirm('Delete this category?');">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                        <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                    </form>
                    <?php endif; ?>
                    <?php else: ?>—<?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="post">
                <input type="hidden" name="action" value="add">
                <div class="modal-header"><h5 class="modal-title">Add Category</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="mb-3"><label class="form-label">Name *</label><input type="text" name="name" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="2"></textarea></div>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary">Add</button></div>
            </form>
        </div>
    </div>
</div>
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="post">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" id="editId">
                <div class="modal-header"><h5 class="modal-title">Edit Category</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="mb-3"><label class="form-label">Name *</label><input type="text" name="name" id="editName" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label">Description</label><textarea name="description" id="editDesc" class="form-control" rows="2"></textarea></div>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary">Update</button></div>
            </form>
        </div>
    </div>
</div>
<script>
document.getElementById('editModal').addEventListener('show.bs.modal', function(e) {
    var btn = e.relatedTarget;
    document.getElementById('editId').value = btn.dataset.id;
    document.getElementById('editName').value = btn.dataset.name;
    document.getElementById('editDesc').value = btn.dataset.desc || '';
});
</script>
<a href="index.php" class="btn btn-outline-primary">Back to Dashboard</a>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
