<?php
/**
 * Session Management
 * Handles secure session initialization and management
 */

// Start output buffering to prevent header issues
if (ob_get_level() === 0) {
    ob_start();
}

// Include configuration
require_once __DIR__ . '/../config/database.php';

// Configure session settings before starting session
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 0); // Set to 1 for HTTPS
ini_set('session.gc_maxlifetime', SESSION_LIFETIME);

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Regenerate session ID periodically for security
if (!isset($_SESSION['last_regeneration'])) {
    $_SESSION['last_regeneration'] = time();
} elseif (time() - $_SESSION['last_regeneration'] > 300) { // 5 minutes
    session_regenerate_id(true);
    $_SESSION['last_regeneration'] = time();
}

// Check session timeout
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > SESSION_LIFETIME)) {
    // Session expired
    session_unset();
    session_destroy();
    session_start();
}

$_SESSION['last_activity'] = time();

/**
 * Start user session
 */
function start_user_session($user_id, $username) {
    $_SESSION['user_id'] = $user_id;
    $_SESSION['username'] = $username;
    $_SESSION['login_time'] = time();
    session_regenerate_id(true);
}

/**
 * End user session
 */
function end_user_session() {
    session_unset();
    session_destroy();
    session_start();
}

/**
 * Check if session is valid
 */
function is_session_valid() {
    return isset($_SESSION['user_id']) && 
           isset($_SESSION['login_time']) && 
           (time() - $_SESSION['login_time'] < SESSION_LIFETIME);
}
?>

