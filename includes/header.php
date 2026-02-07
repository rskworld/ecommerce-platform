<?php
/*
 * E-commerce Platform - rskworld.in | Header. Author: Molla Samser (RSK World) | Year: 2026
 */
$cartCount = getCartCount();
$wishlistCount = count(getWishlistIds());
$base = (strpos($_SERVER['PHP_SELF'] ?? '', '/admin/') !== false) ? '../' : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'Shop') ?> - <?= e(SITE_NAME) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link href="<?= e($base) ?>assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="<?= e($base) ?>index.php"><i class="bi bi-cart3"></i> <?= e(SITE_NAME) ?></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain" aria-label="Toggle menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMain">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="<?= e($base) ?>index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= e($base) ?>products.php">Products</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= e($base) ?>cart.php"><i class="bi bi-cart3 me-1"></i> Cart <?php if ($cartCount > 0): ?><span class="badge bg-light text-primary ms-1"><?= $cartCount ?></span><?php endif; ?></a></li>
                <li class="nav-item"><a class="nav-link" href="<?= e($base) ?>wishlist.php"><i class="bi bi-heart me-1"></i> Wishlist <?php if ($wishlistCount > 0): ?><span class="badge bg-light text-primary ms-1"><?= $wishlistCount ?></span><?php endif; ?></a></li>
                <li class="nav-item"><a class="nav-link" href="<?= e($base) ?>contact.php">Contact</a></li>
            </ul>
            <ul class="navbar-nav">
                <?php if (isLoggedIn()): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" id="userMenu"><i class="bi bi-person-circle me-1"></i><?= e($_SESSION['user_name'] ?? '') ?></a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userMenu">
                            <li><a class="dropdown-item" href="<?= e($base) ?>profile.php"><i class="bi bi-person me-2"></i>Profile</a></li>
                            <li><a class="dropdown-item" href="<?= e($base) ?>my-orders.php"><i class="bi bi-bag me-2"></i>My Orders</a></li>
                        </ul>
                    </li>
                    <?php if (isAdmin()): ?>
                        <li class="nav-item"><a class="nav-link" href="<?= e($base) ?>admin/">Admin</a></li>
                    <?php endif; ?>
                    <li class="nav-item"><a class="nav-link" href="<?= e($base) ?>logout.php">Logout</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="<?= e($base) ?>login.php">Login</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= e($base) ?>register.php">Register</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
<main class="container py-4 main-wrap">
