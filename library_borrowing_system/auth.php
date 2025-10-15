<?php
// auth.php
if (session_status() === PHP_SESSION_NONE) session_start();

/**
 * Require user login and optionally check role
 * @param string|null $role 'user' or 'admin'
 */
function require_login($role = null) {
    if (!isset($_SESSION['user'])) {
        header('Location: login.php');
        exit;
    }
    if ($role && $_SESSION['user']['role'] !== $role) {
        header('Location: login.php');
        exit;
    }
}

// Optional: helper to display flash messages
function flash($key, $message = null) {
    if ($message !== null) {
        $_SESSION[$key] = $message;
    } elseif (isset($_SESSION[$key])) {
        $msg = $_SESSION[$key];
        unset($_SESSION[$key]);
        return $msg;
    }
    return '';
}
