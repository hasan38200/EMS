<?php
// includes/functions.php
if (session_status() === PHP_SESSION_NONE) session_start();

// Check login
function is_logged_in() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

function require_login() {
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

// is_admin helper based on role column if present
function is_admin() {
    if (!is_logged_in()) return false;
    // role might be stored in session or DB; check session first
    if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') return true;
    return false;
}
?>

