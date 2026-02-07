<?php
// Ensure app config is loaded
if (!function_exists('e')) {
    require_once __DIR__ . '/../config/app.php';
}

// Determine current page for navigation highlighting
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Book your dream tour packages across India - Goa, Manali, Jaipur and more">
    <title><?php echo isset($page_title) ? e($page_title) . ' - ' : ''; ?>Travel Booking System</title>
    <link rel="stylesheet" href="<?php echo e($BASE_URL); ?>/assets/css/style.css">
</head>
<body>
    <header class="header">
        <div class="container">
            <nav class="nav">
                <a href="<?php echo e($BASE_URL); ?>/index.php" class="logo">
                    🌍 Travel Booking
                </a>
                <ul class="nav-menu">
                    <li><a href="<?php echo e($BASE_URL); ?>/index.php" class="<?php echo $current_page === 'index.php' ? 'active' : ''; ?>">Home</a></li>
                    <li><a href="<?php echo e($BASE_URL); ?>/tours.php" class="<?php echo $current_page === 'tours.php' ? 'active' : ''; ?>">Tours</a></li>
                    <li><a href="<?php echo e($BASE_URL); ?>/admin/login.php" class="btn-admin">Admin</a></li>
                </ul>
            </nav>
        </div>
    </header>
    <main class="main">
