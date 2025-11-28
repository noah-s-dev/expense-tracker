<?php
/**
 * Main Entry Point
 * Personal Expense Tracker Application
 */

require_once 'includes/config.php';

// Check if user is logged in
if (isLoggedIn() && checkSessionTimeout()) {
    // Redirect to dashboard
    header('Location: pages/dashboard.php');
} else {
    // Redirect to login
    header('Location: pages/login.php');
}

exit();
?>