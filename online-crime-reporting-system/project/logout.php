<?php
require_once 'config/config.php';
require_once 'includes/functions.php';

if (isLoggedIn()) {
    recordAuditLog($conn, $_SESSION['user_id'], 'User Logout', 'Email: ' . ($_SESSION['email'] ?? ''));
}

session_unset();
session_destroy();

header('Location: ' . SITE_URL . 'login.php');
exit;
?>
