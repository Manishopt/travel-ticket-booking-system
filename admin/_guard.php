<?php
/**
 * Admin Authentication Guard
 * Protects admin pages from unauthorized access
 * Include this file at the top of every admin page
 */

// Ensure session is started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if admin is logged in
if (!isset($_SESSION['admin_id']) || empty($_SESSION['admin_id'])) {
    // Not logged in - redirect to login page
    header('Location: ' . (getenv('APP_BASE_URL') ?: '') . '/admin/login.php');
    exit;
}

// Optional: Verify admin still exists in database
// This prevents access if admin account was deleted
if (!isset($_SESSION['admin_verified']) || $_SESSION['admin_verified'] !== true) {
    require_once __DIR__ . '/../config/db.php';
    
    $stmt = $pdo->prepare("SELECT id FROM admins WHERE id = :id");
    $stmt->execute([':id' => $_SESSION['admin_id']]);
    $admin = $stmt->fetch();
    
    if (!$admin) {
        // Admin account no longer exists
        session_destroy();
        header('Location: ' . (getenv('APP_BASE_URL') ?: '') . '/admin/login.php');
        exit;
    }
    
    $_SESSION['admin_verified'] = true;
}
