<?php
/*
 * E-commerce Platform - rskworld.in
 * Cart add/update/remove logic. Works with or without database.
 * Author: Molla Samser (Founder - RSK World)
 * Website: https://rskworld.in
 * Email: help@rskworld.in | support@rskworld.in
 * Phone: +91 93305 39277
 * Address: Nutanhat, Mongolkote, Purba Burdwan, West Bengal, India, 713147
 * Year: 2026
 */

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/functions.php';

function addToCart($productId, $quantity = 1) {
    $product = getProductById($productId);
    if (!$product || (int)$product['stock'] < $quantity) return false;
    if (!USE_DATABASE) {
        if (!isset($_SESSION['demo_cart'])) $_SESSION['demo_cart'] = [];
        $pid = (int)$productId;
        $current = (int)($_SESSION['demo_cart'][$pid] ?? 0);
        $newQty = $current + $quantity;
        if ($newQty > (int)$product['stock']) return false;
        $_SESSION['demo_cart'][$pid] = $newQty;
        return true;
    }
    $pdo = getDbConnection();
    $userId = isLoggedIn() ? $_SESSION['user_id'] : null;
    $sessionId = !$userId ? session_id() : null;
    $stmt = $pdo->prepare('SELECT id, quantity FROM cart WHERE product_id = ? AND ' . ($userId ? 'user_id = ?' : 'session_id = ?'));
    $stmt->execute($userId ? [$productId, $userId] : [$productId, $sessionId]);
    $row = $stmt->fetch();
    if ($row) {
        $newQty = $row['quantity'] + $quantity;
        if ($product['stock'] < $newQty) return false;
        $up = $pdo->prepare('UPDATE cart SET quantity = ? WHERE id = ?');
        $up->execute([$newQty, $row['id']]);
    } else {
        $ins = $pdo->prepare('INSERT INTO cart (user_id, session_id, product_id, quantity) VALUES (?, ?, ?, ?)');
        $ins->execute([$userId, $sessionId, $productId, $quantity]);
    }
    return true;
}

function updateCartQuantity($cartId, $quantity) {
    if (!USE_DATABASE) {
        $productId = (int) str_replace('d_', '', (string)$cartId);
        $product = getProductById($productId);
        if (!$product) return false;
        $qty = max(1, min((int)$quantity, (int)$product['stock']));
        if (!isset($_SESSION['demo_cart'][$productId])) return false;
        $_SESSION['demo_cart'][$productId] = $qty;
        return true;
    }
    $pdo = getDbConnection();
    $userId = isLoggedIn() ? $_SESSION['user_id'] : null;
    $sessionId = !$userId ? session_id() : null;
    $stmt = $pdo->prepare('SELECT c.id, c.product_id, p.stock FROM cart c JOIN products p ON c.product_id = p.id WHERE c.id = ? AND ' . ($userId ? 'c.user_id = ?' : 'c.session_id = ?'));
    $stmt->execute($userId ? [$cartId, $userId] : [$cartId, $sessionId]);
    $row = $stmt->fetch();
    if (!$row) return false;
    $qty = max(1, min((int)$quantity, $row['stock']));
    $pdo->prepare('UPDATE cart SET quantity = ? WHERE id = ?')->execute([$qty, $cartId]);
    return true;
}

function removeFromCart($cartId) {
    if (!USE_DATABASE) {
        $productId = (int) str_replace('d_', '', (string)$cartId);
        if (isset($_SESSION['demo_cart'][$productId])) {
            unset($_SESSION['demo_cart'][$productId]);
            return true;
        }
        return false;
    }
    $pdo = getDbConnection();
    $userId = isLoggedIn() ? $_SESSION['user_id'] : null;
    $sessionId = !$userId ? session_id() : null;
    $stmt = $pdo->prepare('DELETE FROM cart WHERE id = ? AND ' . ($userId ? 'user_id = ?' : 'session_id = ?'));
    $stmt->execute($userId ? [$cartId, $userId] : [$cartId, $sessionId]);
    return $stmt->rowCount() > 0;
}

function getCartItems() {
    if (!USE_DATABASE) {
        $cart = $_SESSION['demo_cart'] ?? [];
        $items = [];
        foreach ($cart as $productId => $quantity) {
            $product = getProductById($productId);
            if ($product) {
                $items[] = [
                    'cart_id' => 'd_' . $productId,
                    'quantity' => (int)$quantity,
                    'product_id' => (int)$productId,
                    'name' => $product['name'],
                    'price' => $product['price'],
                    'image' => $product['image'] ?? null,
                    'stock' => (int)$product['stock'],
                ];
            }
        }
        return $items;
    }
    $pdo = getDbConnection();
    $userId = isLoggedIn() ? $_SESSION['user_id'] : null;
    $sessionId = !$userId ? session_id() : null;
    $stmt = $pdo->prepare('SELECT c.id AS cart_id, c.quantity, p.id AS product_id, p.name, p.price, p.image, p.stock FROM cart c JOIN products p ON c.product_id = p.id WHERE ' . ($userId ? 'c.user_id = ?' : 'c.session_id = ?'));
    $stmt->execute($userId ? [$userId] : [$sessionId]);
    return $stmt->fetchAll();
}

function getCartTotal() {
    $items = getCartItems();
    $total = 0;
    foreach ($items as $item) {
        $total += $item['price'] * $item['quantity'];
    }
    return $total;
}

function clearCart() {
    if (!USE_DATABASE) {
        $_SESSION['demo_cart'] = [];
        return;
    }
    $pdo = getDbConnection();
    $userId = isLoggedIn() ? $_SESSION['user_id'] : null;
    $sessionId = !$userId ? session_id() : null;
    $stmt = $pdo->prepare('DELETE FROM cart WHERE ' . ($userId ? 'user_id = ?' : 'session_id = ?'));
    $stmt->execute($userId ? [$userId] : [$sessionId]);
}
