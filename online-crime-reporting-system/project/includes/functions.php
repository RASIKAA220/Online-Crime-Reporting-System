<?php
/**
 * Helper functions for Online Crime Reporting System
 */

function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === ADMIN_ROLE;
}

function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

function showAlert($type, $message) {
    $alertClass = 'alert-info';
    if ($type === 'success') $alertClass = 'alert-success';
    elseif ($type === 'error' || $type === 'danger') $alertClass = 'alert-danger';
    elseif ($type === 'warning') $alertClass = 'alert-warning';

    echo '<div class="alert ' . $alertClass . ' alert-dismissible fade show" role="alert">';
    echo $message;
    echo '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
    echo '</div>';
}

function recordAuditLog($conn, $user_id, $action, $details = '') {
    $ip_address = $_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN';
    $stmt = $conn->prepare("INSERT INTO audit_logs (user_id, action, details, ip_address) VALUES (?, ?, ?, ?)");
    if ($stmt) {
        $stmt->bind_param("isss", $user_id, $action, $details, $ip_address);
        $stmt->execute();
        $stmt->close();
    }
}

function generateCaseNumber() {
    return 'CASE-' . strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 8));
}

function getStatusBadgeColor($status) {
    switch (strtolower($status)) {
        case 'filed':
            return 'info';
        case 'under_review':
            return 'warning text-dark';
        case 'investigating':
            return 'primary';
        case 'resolved':
            return 'success';
        case 'closed':
            return 'secondary';
        default:
            return 'secondary';
    }
}

function getPriorityBadgeColor($priority) {
    switch (strtolower($priority)) {
        case 'low':
            return 'secondary';
        case 'medium':
            return 'info';
        case 'high':
            return 'danger';
        case 'critical':
            return 'danger';
        default:
            return 'secondary';
    }
}

function formatDate($date) {
    if (empty($date)) return 'N/A';
    return date('d-M-Y', strtotime($date));
}

function formatDateTime($datetime) {
    if (empty($datetime)) return 'N/A';
    return date('d-M-Y h:i A', strtotime($datetime));
}
?>
