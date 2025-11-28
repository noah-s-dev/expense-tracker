<?php
/**
 * Database Configuration
 * Contains database connection settings and credentials
 */

// Database configuration constants
define('DB_HOST', 'localhost');
define('DB_NAME', 'expense_tracker');
define('DB_USER', 'root'); // Change this for production
define('DB_PASS', ''); // Change this for production
define('DB_CHARSET', 'utf8mb4');

// Application configuration
define('APP_NAME', 'Personal Expense Tracker');
define('APP_VERSION', '1.0.0');
define('BASE_URL', 'http://localhost/expense-tracker'); // Change this for production

// Security configuration
define('SESSION_LIFETIME', 3600); // 1 hour in seconds
define('PASSWORD_MIN_LENGTH', 6);
define('HASH_ALGORITHM', PASSWORD_DEFAULT);

// Timezone setting
date_default_timezone_set('UTC');

// Error reporting (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Note: Session configuration is handled in includes/session.php
?>

