<?php
/*
 * E-commerce Platform - rskworld.in
 * User profile edit (name, email, address, change password).
 * Author: Molla Samser (Founder - RSK World)
 * Website: https://rskworld.in
 * Email: help@rskworld.in | support@rskworld.in
 * Phone: +91 93305 39277
 * Address: Nutanhat, Mongolkote, Purba Burdwan, West Bengal, India, 713147
 * Year: 2026
 */

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

if (!USE_DATABASE) {
    $user = $_SESSION['demo_profile'] ?? ['name' => $_SESSION['user_name'] ?? '', 'email' => '', 'phone' => '', 'address' => ''];
} else {
    $pdo = getDbConnection();
    $stmt = $pdo->prepare('SELECT name, email, phone, address FROM users WHERE id = ?');
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();
}
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $newPassword = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    if (!$name || !$email) {
        $error = 'Name and email are required.';
    } elseif (!USE_DATABASE) {
        $_SESSION['demo_profile'] = ['name' => $name, 'email' => $email, 'phone' => $phone, 'address' => $address];
        $_SESSION['user_name'] = $name;
        $user = $_SESSION['demo_profile'];
        $success = 'Profile updated (demo mode).';
    } else {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ? AND id != ?');
        $stmt->execute([$email, $_SESSION['user_id']]);
        if ($stmt->fetch()) {
            $error = 'Email already in use by another account.';
        } else {
            if ($newPassword !== '') {
                if (strlen($newPassword) < 6) {
                    $error = 'New password must be at least 6 characters.';
                } elseif ($newPassword !== $confirmPassword) {
                    $error = 'New passwords do not match.';
                } else {
                    $hash = password_hash($newPassword, PASSWORD_DEFAULT);
                    $up = $pdo->prepare('UPDATE users SET name = ?, email = ?, phone = ?, address = ?, password = ? WHERE id = ?');
                    $up->execute([$name, $email, $phone, $address, $hash, $_SESSION['user_id']]);
                    $_SESSION['user_name'] = $name;
                    $success = 'Profile and password updated.';
                    $user = ['name' => $name, 'email' => $email, 'phone' => $phone, 'address' => $address];
                }
            } else {
                $up = $pdo->prepare('UPDATE users SET name = ?, email = ?, phone = ?, address = ? WHERE id = ?');
                $up->execute([$name, $email, $phone, $address, $_SESSION['user_id']]);
                $_SESSION['user_name'] = $name;
                $success = 'Profile updated.';
                $user = ['name' => $name, 'email' => $email, 'phone' => $phone, 'address' => $address];
            }
        }
    }
    if ($error) {
        $user = ['name' => $name, 'email' => $email, 'phone' => $phone, 'address' => $address];
    }
}

$pageTitle = 'Profile';
require_once __DIR__ . '/includes/header.php';
?>

<h1 class="h3 mb-4">My Profile</h1>
<?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<div class="card">
    <div class="card-body">
        <form method="post">
            <div class="mb-3">
                <label class="form-label">Name *</label>
                <input type="text" name="name" class="form-control" value="<?= e($user['name'] ?? '') ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email *</label>
                <input type="email" name="email" class="form-control" value="<?= e($user['email'] ?? '') ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Phone</label>
                <input type="text" name="phone" class="form-control" value="<?= e($user['phone'] ?? '') ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Address</label>
                <textarea name="address" class="form-control" rows="3"><?= e($user['address'] ?? '') ?></textarea>
            </div>
            <hr>
            <h6 class="mb-3">Change Password (leave blank to keep current)</h6>
            <div class="mb-3">
                <label class="form-label">New Password</label>
                <input type="password" name="new_password" class="form-control" placeholder="Min 6 characters">
            </div>
            <div class="mb-3">
                <label class="form-label">Confirm New Password</label>
                <input type="password" name="confirm_password" class="form-control">
            </div>
            <button type="submit" class="btn btn-primary">Update Profile</button>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
