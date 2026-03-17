<?php
session_start();

// ==================== DATABASE CONFIGURATION ====================
define('DB_HOST','localhost');
define('DB_USER','root');
define('DB_PASS','');
define('DB_NAME','online_store');

// ==================== PAYMONGO API KEYS ====================
// ⚠️ IMPORTANT: Replace with your actual PayMongo API keys from https://dashboard.paymongo.com/
// Test Keys (for development):
define('PAYMONGO_SECRET_KEY', 'sk_test_8BVEw9V6HkhiFf8ZYT92xPfN');
define('PAYMONGO_PUBLIC_KEY', 'pk_test_Ptmfqg6hAgr7xvm8jSNJWRKG');

// ==================== APPLICATION SETTINGS ====================
define('APP_NAME', 'Online Store');
define('APP_URL', 'http://localhost/online_store_mvc');
define('CURRENCY', 'PHP');

// ==================== ERROR LOGGING ====================
define('LOG_DIR', dirname(__DIR__) . '/logs/');

// Create logs directory if it doesn't exist
if (!is_dir(LOG_DIR)) {
    mkdir(LOG_DIR, 0755, true);
}

ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', LOG_DIR . 'error.log');

// ==================== DATABASE CONNECTION ====================
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if($conn->connect_error) {
    error_log("Database Connection failed: " . $conn->connect_error);
    die("Database connection failed. Please check the configuration.");
}

// Set charset to utf8
$conn->set_charset("utf8");
?>
