<?php
/**
 * Abuja Property Agency - Configuration File
 * Update these values to match your cPanel database settings
 */

// Prevent direct access
if (!defined('SITE_INIT')) define('SITE_INIT', true);

// Database Configuration (Update with your cPanel MySQL details)
define('DB_HOST', 'localhost');
define('DB_NAME', 'your_database_name');     // e.g. cpaneluser_abuja_property
define('DB_USER', 'your_database_user');     // e.g. cpaneluser_admin
define('DB_PASS', 'your_database_password');
define('DB_CHARSET', 'utf8mb4');

// Site Configuration
define('SITE_NAME', 'Abuja Property Agency');
define('SITE_TAGLINE', 'Your Trusted Real Estate Partner in Nigeria\'s Capital');
define('SITE_URL', 'https://yourdomain.com'); // Update this
define('SITE_EMAIL', 'info@abujaproperty.ng');
define('SITE_PHONE', '+234 801 234 5678');
define('SITE_WHATSAPP', '2348012345678'); // Without + for WhatsApp links
define('SITE_ADDRESS', 'Plot 123, Aminu Kano Crescent, Wuse 2, Abuja');

// Upload directory for property images
define('UPLOAD_DIR', __DIR__ . '/../assets/uploads/');
define('UPLOAD_URL', 'assets/uploads/');

// Timezone
date_default_timezone_set('Africa/Lagos');

// Error reporting (turn OFF in production)
ini_set('display_errors', 0);
error_reporting(E_ALL);

// Session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Helper function: format Naira price
function formatNaira($amount) {
    if ($amount >= 1000000000) {
        return '₦' . number_format($amount / 1000000000, 2) . 'B';
    } elseif ($amount >= 1000000) {
        return '₦' . number_format($amount / 1000000, 1) . 'M';
    } elseif ($amount >= 1000) {
        return '₦' . number_format($amount / 1000, 0) . 'K';
    }
    return '₦' . number_format($amount, 0);
}

// Helper function: sanitize input
function clean($data) {
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

// Helper function: redirect
function redirect($url) {
    header("Location: $url");
    exit;
}

// Helper function: check admin login
function isAdminLoggedIn() {
    return isset($_SESSION['admin_id']) && !empty($_SESSION['admin_id']);
}

// Helper function: require admin login
function requireAdmin() {
    if (!isAdminLoggedIn()) {
        redirect('login.php');
    }
}
