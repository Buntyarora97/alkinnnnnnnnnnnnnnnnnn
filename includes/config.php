<?php

// Secure session settings for shared hosting
if (session_status() == PHP_SESSION_NONE && !headers_sent()) {
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_only_cookies', 1);
    ini_set('session.cookie_secure', 0); // Set to 1 if using HTTPS
    session_start();
}

require_once __DIR__ . '/database.php';

// Include all model classes
require_once __DIR__ . '/models/Product.php';
require_once __DIR__ . '/models/Category.php';
require_once __DIR__ . '/models/Admin.php';
require_once __DIR__ . '/models/Order.php';
require_once __DIR__ . '/models/User.php';
require_once __DIR__ . '/models/ContactInquiry.php';
require_once __DIR__ . '/models/Review.php';
require_once __DIR__ . '/models/ProductImage.php';
require_once __DIR__ . '/models/Setting.php';
require_once __DIR__ . '/models/Hero.php';
require_once __DIR__ . '/models/Story.php';
// Constants
define('SITE_NAME', '');
define('SITE_DOMAIN', '');
define('SITE_EMAIL', '');
define('SITE_PHONE', '');
define('SITE_ADDRESS', 'Bathinda 151001');
define('SITE_TAGLINE', '');
define('CURRENCY', '₹');
define('FREE_SHIPPING_ABOVE', 499);


/* ======================
   SITE CONFIG
====================== */
if (!defined('SITE_NAME')) {
    define('SITE_NAME', 'Alkin water purifier');
}

if (!defined('SITE_DOMAIN')) {
    define('SITE_DOMAIN', 'buntytech.online');
}

if (!defined('CURRENCY')) {
    define('CURRENCY', '₹');
}

function getCartTotal() {
    $total = 0;
    if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $item) {
            $total += (($item['price'] ?? 0) * ($item['quantity'] ?? 0));
        }
    }
    return $total;
}

function getCartMrpTotal() {
    $total = 0;
    if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $item) {
            $total += (($item['mrp'] ?? $item['price']) * ($item['quantity'] ?? 0));
        }
    }
    return $total;
}

function getGlobalOfferPercent() {
    try {
        $stmt = db()->prepare("SELECT value FROM settings WHERE key = 'global_offer_percent'");
        $stmt->execute();
        return (float)($stmt->fetchColumn() ?: 10);
    } catch (Exception $e) {
        return 10;
    }
}

function getShippingFee($subtotal) {
    if ($subtotal >= FREE_SHIPPING_ABOVE) {
        return 0;
    }
    return 50; // Flat fee or load from settings
}

// Security Helper
function e($text) {
    return htmlspecialchars($text ?? '', ENT_QUOTES, 'UTF-8');
}

function getCartCount() {
    $count = 0;
    if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $item) {
            $count += ($item['quantity'] ?? 0);
        }
    }
    return $count;
}

define('UPI_ID', Setting::get('UPI_ID', '9953835017@ybl'));
define('UPI_HOLDER_NAME', Setting::get('UPI_HOLDER_NAME', 'Livvra'));
function checkDelivery($pincode) {
    // In production, this could query a database or API
    $available_pincodes = ['151001', '110001', '400001']; 
    return in_array($pincode, $available_pincodes);
}