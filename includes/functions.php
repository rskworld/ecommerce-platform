<?php
/*
 * E-commerce Platform - rskworld.in
 * Helper functions.
 * Author: Molla Samser (Founder - RSK World)
 * Website: https://rskworld.in
 * Email: help@rskworld.in | support@rskworld.in
 * Phone: +91 93305 39277
 * Address: Nutanhat, Mongolkote, Purba Burdwan, West Bengal, India, 713147
 * Year: 2026
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
if (!USE_DATABASE) {
    require_once __DIR__ . '/demo-data.php';
}

function e($str) {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

function redirect($url, $code = 302) {
    header('Location: ' . $url, true, $code);
    exit;
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function getCartCount() {
    if (!USE_DATABASE) {
        $cart = $_SESSION['demo_cart'] ?? [];
        return array_sum($cart);
    }
    $pdo = getDbConnection();
    if (isLoggedIn()) {
        $stmt = $pdo->prepare('SELECT COALESCE(SUM(quantity), 0) FROM cart WHERE user_id = ?');
        $stmt->execute([$_SESSION['user_id']]);
    } else {
        $sid = session_id();
        $stmt = $pdo->prepare('SELECT COALESCE(SUM(quantity), 0) FROM cart WHERE session_id = ?');
        $stmt->execute([$sid]);
    }
    return (int) $stmt->fetchColumn();
}

function getCategories() {
    if (!USE_DATABASE) {
        return getDemoCategories();
    }
    $pdo = getDbConnection();
    $stmt = $pdo->query('SELECT * FROM categories ORDER BY name');
    return $stmt->fetchAll();
}

function getProducts($categoryId = null, $limit = null, $search = null, $sort = 'newest', $offset = 0) {
    if (!USE_DATABASE) {
        $products = getDemoProducts();
        if ($categoryId) {
            $products = array_filter($products, function ($p) use ($categoryId) { return (int)$p['category_id'] === (int)$categoryId; });
        }
        if ($search !== null && $search !== '') {
            $q = strtolower($search);
            $products = array_filter($products, function ($p) use ($q) {
                return strpos(strtolower($p['name']), $q) !== false || strpos(strtolower($p['description'] ?? ''), $q) !== false;
            });
        }
        usort($products, function ($a, $b) use ($sort) {
            if ($sort === 'price_asc') return $a['price'] <=> $b['price'];
            if ($sort === 'price_desc') return $b['price'] <=> $a['price'];
            if ($sort === 'name') return strcmp($a['name'], $b['name']);
            return 0;
        });
        $products = array_values($products);
        if ($offset > 0) $products = array_slice($products, $offset);
        if ($limit) $products = array_slice($products, 0, (int)$limit);
        return $products;
    }
    $pdo = getDbConnection();
    $sql = 'SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON p.category_id = c.id WHERE p.is_active = 1';
    $params = [];
    if ($categoryId) {
        $sql .= ' AND p.category_id = ?';
        $params[] = $categoryId;
    }
    if ($search !== null && $search !== '') {
        $sql .= ' AND (p.name LIKE ? OR p.description LIKE ?)';
        $term = '%' . $search . '%';
        $params[] = $term;
        $params[] = $term;
    }
    switch ($sort) {
        case 'price_asc': $sql .= ' ORDER BY p.price ASC'; break;
        case 'price_desc': $sql .= ' ORDER BY p.price DESC'; break;
        case 'name': $sql .= ' ORDER BY p.name ASC'; break;
        case 'newest':
        default: $sql .= ' ORDER BY p.created_at DESC'; break;
    }
    if ($limit) {
        $sql .= ' LIMIT ' . (int) $limit;
    }
    if ($offset > 0) {
        $sql .= ' OFFSET ' . (int) $offset;
    }
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function getProductsCount($categoryId = null, $search = null) {
    if (!USE_DATABASE) {
        $products = getDemoProducts();
        if ($categoryId) {
            $products = array_filter($products, function ($p) use ($categoryId) { return (int)$p['category_id'] === (int)$categoryId; });
        }
        if ($search !== null && $search !== '') {
            $q = strtolower($search);
            $products = array_filter($products, function ($p) use ($q) {
                return strpos(strtolower($p['name']), $q) !== false || strpos(strtolower($p['description'] ?? ''), $q) !== false;
            });
        }
        return count($products);
    }
    $pdo = getDbConnection();
    $sql = 'SELECT COUNT(*) FROM products p WHERE p.is_active = 1';
    $params = [];
    if ($categoryId) {
        $sql .= ' AND p.category_id = ?';
        $params[] = $categoryId;
    }
    if ($search !== null && $search !== '') {
        $sql .= ' AND (p.name LIKE ? OR p.description LIKE ?)';
        $term = '%' . $search . '%';
        $params[] = $term;
        $params[] = $term;
    }
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return (int) $stmt->fetchColumn();
}

function getProductBySlug($slug) {
    if (!USE_DATABASE) {
        foreach (getDemoProducts() as $p) {
            if ($p['slug'] === $slug) return $p;
        }
        return null;
    }
    $pdo = getDbConnection();
    $stmt = $pdo->prepare('SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON p.category_id = c.id WHERE p.slug = ? AND p.is_active = 1');
    $stmt->execute([$slug]);
    return $stmt->fetch();
}

function getProductById($id) {
    if (!USE_DATABASE) {
        foreach (getDemoProducts() as $p) {
            if ((int)$p['id'] === (int)$id) return $p;
        }
        return null;
    }
    $pdo = getDbConnection();
    $stmt = $pdo->prepare('SELECT * FROM products WHERE id = ?');
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function generateOrderNumber() {
    return 'ORD-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));
}

function slugify($text) {
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
    $text = preg_replace('~[^-\w]+~', '', $text);
    $text = trim($text, '-');
    return strtolower($text ?: 'product');
}

function getCategoryById($id) {
    if (!USE_DATABASE) {
        foreach (getDemoCategories() as $c) {
            if ((int)$c['id'] === (int)$id) return $c;
        }
        return null;
    }
    $pdo = getDbConnection();
    $stmt = $pdo->prepare('SELECT * FROM categories WHERE id = ?');
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function getUserOrders($userId) {
    if (!USE_DATABASE) {
        $orders = $_SESSION['demo_orders'] ?? [];
        return array_values(array_filter($orders, function ($o) use ($userId) { return (int)($o['user_id'] ?? 0) === (int)$userId; }));
    }
    $pdo = getDbConnection();
    $stmt = $pdo->prepare('SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC');
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}

function getOrderById($id, $checkUser = null) {
    if (!USE_DATABASE) {
        $orders = $_SESSION['demo_orders'] ?? [];
        foreach ($orders as $o) {
            if ((int)$o['id'] === (int)$id) {
                if ($checkUser !== null && (int)($o['user_id'] ?? 0) !== (int)$checkUser) return null;
                $o['user_name'] = $o['shipping_name'] ?? 'Guest';
                $o['user_email'] = $o['shipping_email'] ?? '';
                return $o;
            }
        }
        return null;
    }
    $pdo = getDbConnection();
    $sql = 'SELECT o.*, u.name AS user_name, u.email AS user_email FROM orders o JOIN users u ON o.user_id = u.id WHERE o.id = ?';
    $params = [$id];
    if ($checkUser !== null) {
        $sql .= ' AND o.user_id = ?';
        $params[] = $checkUser;
    }
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetch();
}

function getOrderItems($orderId) {
    if (!USE_DATABASE) {
        return $_SESSION['demo_order_items'][$orderId] ?? [];
    }
    $pdo = getDbConnection();
    $stmt = $pdo->prepare('SELECT * FROM order_items WHERE order_id = ?');
    $stmt->execute([$orderId]);
    return $stmt->fetchAll();
}

function addRecentlyViewed($productId) {
    $key = 'recently_viewed';
    if (!isset($_SESSION[$key])) $_SESSION[$key] = [];
    $arr = &$_SESSION[$key];
    $arr = array_diff($arr, [(int)$productId]);
    array_unshift($arr, (int)$productId);
    $_SESSION[$key] = array_slice(array_values($arr), 0, 10);
}

function getRecentlyViewed($limit = 4) {
    $ids = $_SESSION['recently_viewed'] ?? [];
    if (empty($ids)) return [];
    $out = [];
    foreach (array_slice($ids, 0, $limit) as $id) {
        $p = getProductById($id);
        if ($p) $out[] = $p;
    }
    return $out;
}

function getWishlistIds() {
    return array_values($_SESSION['wishlist'] ?? []);
}

function toggleWishlist($productId) {
    $id = (int)$productId;
    if (!isset($_SESSION['wishlist'])) $_SESSION['wishlist'] = [];
    $key = array_search($id, $_SESSION['wishlist']);
    if ($key !== false) {
        unset($_SESSION['wishlist'][$key]);
        $_SESSION['wishlist'] = array_values($_SESSION['wishlist']);
        return false;
    }
    $_SESSION['wishlist'][] = $id;
    return true;
}

function isInWishlist($productId) {
    return in_array((int)$productId, getWishlistIds());
}

function getWishlistProducts() {
    $ids = getWishlistIds();
    if (empty($ids)) return [];
    $out = [];
    foreach ($ids as $id) {
        $p = getProductById($id);
        if ($p) $out[] = $p;
    }
    return $out;
}

function getRelatedProducts($product, $limit = 4) {
    $categoryId = (int)$product['category_id'];
    $excludeId = (int)$product['id'];
    $all = getProducts($categoryId, $limit + 5);
    $out = [];
    foreach ($all as $p) {
        if ((int)$p['id'] !== $excludeId && count($out) < $limit) $out[] = $p;
    }
    return $out;
}

function renderBreadcrumb($items) {
    $html = '<nav class="breadcrumb-nav" aria-label="Breadcrumb"><ol class="breadcrumb mb-0 flex-wrap bg-transparent p-0">';
    $last = count($items) - 1;
    foreach ($items as $i => $item) {
        $label = $item['label'] ?? '';
        $url = $item['url'] ?? '';
        if ($i === $last) {
            $html .= '<li class="breadcrumb-item active" aria-current="page">' . e($label) . '</li>';
        } else {
            $html .= '<li class="breadcrumb-item"><a href="' . e($url) . '">' . e($label) . '</a></li>';
        }
    }
    $html .= '</ol></nav>';
    return $html;
}
