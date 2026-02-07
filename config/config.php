<?php
/*
 * E-commerce Platform - rskworld.in
 * Application configuration.
 * Author: Molla Samser (Founder - RSK World)
 * Website: https://rskworld.in
 * Email: help@rskworld.in | support@rskworld.in
 * Phone: +91 93305 39277
 * Address: Nutanhat, Mongolkote, Purba Burdwan, West Bengal, India, 713147
 * Year: 2026
 */

define('SITE_NAME', 'E-commerce Platform');
define('SITE_URL', 'http://localhost/project/multi-language-projects/ecommerce-platform/ecommerce-platform');
define('CURRENCY', '₹');

// false = run without database (demo data, cart/orders in session). true = use MySQL.
define('USE_DATABASE', false);  // Set to true when database is ready (run database/schema.sql).
define('SESSION_LIFETIME', 3600 * 24);
define('UPLOAD_PATH', __DIR__ . '/../uploads/');

// Payment (demo mode - set your keys in production)
define('PAYMENT_MODE', 'demo'); // demo | razorpay | stripe
define('RAZORPAY_KEY_ID', '');
define('RAZORPAY_KEY_SECRET', '');

// RSK World credits (for footer/credits)
define('RSK_AUTHOR', 'Molla Samser');
define('RSK_WEBSITE', 'https://rskworld.in');
define('RSK_EMAIL', 'help@rskworld.in');
define('RSK_PHONE', '+91 93305 39277');
define('RSK_ADDRESS', 'Nutanhat, Mongolkote, Purba Burdwan, West Bengal, India, 713147');
define('RSK_YEAR', '2026');
