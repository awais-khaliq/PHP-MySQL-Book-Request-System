<?php
// =============================================
// Session Auth Helper
// Awais bin Abdul Khaliq | 22P-9384 | Sec A
// =============================================

// suppress notices/warnings in production
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

session_start();

// check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// check if admin is logged in
function isAdmin() {
    return isset($_SESSION['admin_id']);
}

// check if super admin
function isSuperAdmin() {
    return isset($_SESSION['admin_id']) && $_SESSION['admin_role'] === 'superadmin';
}

// redirect if not logged in as user
function requireUser() {
    if (!isLoggedIn()) {
        header("Location: /book-request-system/user/login.php");
        exit;
    }
}

// redirect if not logged in as admin
function requireAdmin() {
    if (!isAdmin()) {
        header("Location: /book-request-system/admin/login.php");
        exit;
    }
}

// redirect if not super admin
function requireSuperAdmin() {
    if (!isSuperAdmin()) {
        header("Location: /book-request-system/superadmin/login.php");
        exit;
    }
}
?>
