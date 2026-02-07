<?php
/*
 * E-commerce Platform - rskworld.in
 * Demo data when USE_DATABASE is false (no MySQL required).
 * Author: Molla Samser (Founder - RSK World)
 * Website: https://rskworld.in
 * Email: help@rskworld.in | support@rskworld.in
 * Phone: +91 93305 39277
 * Address: Nutanhat, Mongolkote, Purba Burdwan, West Bengal, India, 713147
 * Year: 2026
 */

function getDemoCategories() {
    return [
        ['id' => 1, 'name' => 'Electronics', 'slug' => 'electronics', 'description' => 'Electronic devices and gadgets'],
        ['id' => 2, 'name' => 'Clothing', 'slug' => 'clothing', 'description' => 'Fashion and apparel'],
        ['id' => 3, 'name' => 'Books', 'slug' => 'books', 'description' => 'Books and stationery'],
    ];
}

function getDemoProducts() {
    $all = [
        ['id' => 1, 'category_id' => 1, 'name' => 'Wireless Headphones', 'slug' => 'wireless-headphones', 'description' => 'Premium wireless Bluetooth headphones with noise cancellation.', 'price' => 2999.00, 'stock' => 50, 'image' => null, 'is_active' => 1, 'category_name' => 'Electronics'],
        ['id' => 2, 'category_id' => 1, 'name' => 'Smart Watch', 'slug' => 'smart-watch', 'description' => 'Feature-rich smartwatch with health tracking.', 'price' => 4999.00, 'stock' => 30, 'image' => null, 'is_active' => 1, 'category_name' => 'Electronics'],
        ['id' => 3, 'category_id' => 2, 'name' => 'Cotton T-Shirt', 'slug' => 'cotton-tshirt', 'description' => 'Comfortable 100% cotton t-shirt.', 'price' => 599.00, 'stock' => 100, 'image' => null, 'is_active' => 1, 'category_name' => 'Clothing'],
        ['id' => 4, 'category_id' => 2, 'name' => 'Denim Jeans', 'slug' => 'denim-jeans', 'description' => 'Classic fit denim jeans.', 'price' => 1299.00, 'stock' => 60, 'image' => null, 'is_active' => 1, 'category_name' => 'Clothing'],
        ['id' => 5, 'category_id' => 3, 'name' => 'PHP Programming Book', 'slug' => 'php-programming-book', 'description' => 'Learn PHP and MySQL for web development.', 'price' => 449.00, 'stock' => 25, 'image' => null, 'is_active' => 1, 'category_name' => 'Books'],
    ];
    return $all;
}
