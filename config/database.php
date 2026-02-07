<?php
/*
 * E-commerce Platform - rskworld.in
 * Database configuration and connection. Set USE_DATABASE to true in config.php to use MySQL.
 * Author: Molla Samser (Founder - RSK World)
 * Website: https://rskworld.in
 * Email: help@rskworld.in | support@rskworld.in
 * Phone: +91 93305 39277
 * Address: Nutanhat, Mongolkote, Purba Burdwan, West Bengal, India, 713147
 * Year: 2026
 */

if (!defined('USE_DATABASE')) {
    require_once __DIR__ . '/config.php';
}

// Use LOCAL when developing on Laragon/PC. Use REMOTE when site is on ByetHost server.
define('USE_LOCAL_DB', true);  // true = Laragon (localhost) | false = ByetHost (when uploaded)

if (USE_LOCAL_DB) {
    define('DB_HOST', 'localhost');
    define('DB_NAME', 'ecommerce_platform');
    define('DB_USER', 'root');
    define('DB_PASS', '');
} else {
    define('DB_HOST', 'sql103.byethost11.com');
    define('DB_NAME', 'b11_41100569_1');
    define('DB_USER', 'b11_41100569');
    define('DB_PASS', '123456');
}

function getDbConnection() {
    if (defined('USE_DATABASE') && !USE_DATABASE) {
        return null;
    }
    static $pdo = null;
    if ($pdo === null) {
        try {
            $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        } catch (PDOException $e) {
            $msg = 'Database connection failed. ';
            $msg .= 'Error: ' . htmlspecialchars($e->getMessage());
            $msg .= ' (Host: ' . DB_HOST . ', DB: ' . DB_NAME . ')';
            die($msg);
        }
    }
    return $pdo;
}
