<?php
/**
 * Admin Logout Handler
 */

require_once 'includes/config.php';

// Clear admin session
unset($_SESSION['admin_authenticated']);
unset($_SESSION['admin_login_time']);

// Destroy session if no other data
if (empty($_SESSION)) {
    session_destroy();
}

// Redirect to login page
header('Location: admin-login.php');
exit;
?>
