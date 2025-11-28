<?php
/**
 * User Logout Page
 */

require_once '../includes/session.php';
require_once '../includes/functions.php';

// End user session
end_user_session();

// Redirect to login page with message
redirect_with_message('login.php', 'You have been logged out successfully.');
?>

