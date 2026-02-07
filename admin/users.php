<?php
/*
 * E-commerce Platform - rskworld.in
 * Admin users list.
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
    $users = [
        ['id' => 1, 'name' => 'Demo Admin', 'email' => 'admin@demo.com', 'role' => 'admin', 'created_at' => date('Y-m-d H:i:s')],
        ['id' => 2, 'name' => 'Demo User', 'email' => 'customer@demo.com', 'role' => 'customer', 'created_at' => date('Y-m-d H:i:s')],
    ];
} else {
    $pdo = getDbConnection();
    $users = $pdo->query('SELECT id, name, email, role, created_at FROM users ORDER BY created_at DESC')->fetchAll();
}
$pageTitle = 'Users';
require_once __DIR__ . '/../includes/header.php';
?>

<h1 class="h3 mb-4">Users</h1>
<div class="table-responsive">
    <table class="table table-striped">
        <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Joined</th></tr></thead>
        <tbody>
            <?php foreach ($users as $u): ?>
            <tr>
                <td><?= (int)$u['id'] ?></td>
                <td><?= e($u['name']) ?></td>
                <td><?= e($u['email']) ?></td>
                <td><span class="badge <?= $u['role'] === 'admin' ? 'bg-danger' : 'bg-secondary' ?>"><?= e($u['role']) ?></span></td>
                <td><?= date('M j, Y', strtotime($u['created_at'])) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<a href="index.php" class="btn btn-outline-primary">Back to Dashboard</a>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
