<?php
/**
 * Application Configuration
 * Session management, CSRF protection, and global settings
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Set timezone to Asia/Kolkata
date_default_timezone_set('Asia/Kolkata');

// Base URL configuration - read from environment or default to empty
$BASE_URL = getenv('APP_BASE_URL') ?: '';

/**
 * Generate CSRF token if not exists
 */
function get_csrf_token() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Output CSRF hidden input field
 */
function csrf_field() {
    $token = get_csrf_token();
    echo '<input type="hidden" name="csrf_token" value="' . htmlspecialchars($token, ENT_QUOTES, 'UTF-8') . '">';
}

/**
 * Verify CSRF token from POST request
 * Dies with 400 error if token is invalid
 */
function verify_csrf() {
    if (!isset($_POST['csrf_token']) || !isset($_SESSION['csrf_token'])) {
        http_response_code(400);
        die("CSRF token missing.");
    }
    
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        http_response_code(400);
        die("CSRF token mismatch.");
    }
}

/**
 * Sanitize output for HTML display
 */
function e($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

/**
 * Format currency in INR
 */
function format_currency($amount) {
    return '₹' . number_format($amount, 0, '.', ',');
}

/**
 * Format date for display
 */
function format_date($date) {
    return date('d M Y', strtotime($date));
}
