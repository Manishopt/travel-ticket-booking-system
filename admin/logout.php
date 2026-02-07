<?php
/**
 * Admin Logout
 * Destroys session and redirects to login
 */

session_start();

// Destroy all session data
$_SESSION = [];

// Destroy the session cookie
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time() - 3600, '/');
}

// Destroy the session
session_destroy();

// Redirect to login page
$BASE_URL = getenv('APP_BASE_URL') ?: '';
header('Location: ' . $BASE_URL . '/admin/login.php');
exit;
