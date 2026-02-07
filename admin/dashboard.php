<?php
/**
 * Admin Dashboard
 * Overview of tours and recent bookings
 */

require_once __DIR__ . '/_guard.php';
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/db.php';

// Fetch recent tours
$stmt = $pdo->query("SELECT * FROM tours ORDER BY created_at DESC LIMIT 10");
$tours = $stmt->fetchAll();

// Fetch recent bookings with tour information
$stmt = $pdo->query("
    SELECT 
        b.*,
        t.title as tour_title
    FROM bookings b
    JOIN tours t ON b.tour_id = t.id
    ORDER BY b.created_at DESC
    LIMIT 20
");
$bookings = $stmt->fetchAll();

// Get statistics
$stmt = $pdo->query("SELECT COUNT(*) as total FROM tours");
$total_tours = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT COUNT(*) as total FROM bookings");
$total_bookings = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT COUNT(*) as total FROM bookings WHERE status = 'PENDING'");
$pending_bookings = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT SUM(total_amount) as total FROM bookings WHERE status = 'PAID'");
$total_revenue = $stmt->fetch()['total'] ?? 0;

$page_title = 'Dashboard';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($page_title); ?> - Admin Panel</title>
    <link rel="stylesheet" href="<?php echo e($BASE_URL); ?>/assets/css/style.css">
</head>
<body>
    <div class="admin-layout">
        <aside class="admin-sidebar">
            <div class="sidebar-header">
                <h2>🌍 Admin Panel</h2>
                <p><?php echo e($_SESSION['admin_email']); ?></p>
            </div>
            <nav class="sidebar-nav">
                <a href="<?php echo e($BASE_URL); ?>/admin/dashboard.php" class="active">📊 Dashboard</a>
                <a href="<?php echo e($BASE_URL); ?>/admin/tour_new.php">➕ Add Tour</a>
                <a href="<?php echo e($BASE_URL); ?>/admin/profile.php">👤 Profile</a>
                <a href="<?php echo e($BASE_URL); ?>/admin/logout.php">🚪 Logout</a>
            </nav>
            <div class="sidebar-footer">
                <a href="<?php echo e($BASE_URL); ?>/index.php" target="_blank">← View Website</a>
            </div>
        </aside>
        
        <main class="admin-content">
            <div class="admin-header">
                <h1>Dashboard</h1>
            </div>
            
            <!-- Statistics Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">🎯</div>
                    <div class="stat-info">
                        <h3><?php echo e($total_tours); ?></h3>
                        <p>Total Tours</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">📋</div>
                    <div class="stat-info">
                        <h3><?php echo e($total_bookings); ?></h3>
                        <p>Total Bookings</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">⏳</div>
                    <div class="stat-info">
                        <h3><?php echo e($pending_bookings); ?></h3>
                        <p>Pending Bookings</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">💰</div>
                    <div class="stat-info">
                        <h3><?php echo e(format_currency($total_revenue)); ?></h3>
                        <p>Total Revenue</p>
                    </div>
                </div>
            </div>
            
            <!-- Tours Table -->
            <div class="admin-section">
                <div class="section-header">
                    <h2>Recent Tours</h2>
                    <a href="<?php echo e($BASE_URL); ?>/admin/tour_new.php" class="btn btn-primary">Add New Tour</a>
                </div>
                
                <?php if (count($tours) > 0): ?>
                    <div class="table-responsive">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Title</th>
                                    <th>Location</th>
                                    <th>Start Date</th>
                                    <th>Duration</th>
                                    <th>Price</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($tours as $tour): ?>
                                    <tr>
                                        <td><?php echo e($tour['id']); ?></td>
                                        <td><?php echo e($tour['title']); ?></td>
                                        <td><?php echo e($tour['location']); ?></td>
                                        <td><?php echo e(format_date($tour['start_date'])); ?></td>
                                        <td><?php echo e($tour['duration_days']); ?> days</td>
                                        <td><?php echo e(format_currency($tour['price'])); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="notice notice-info">
                        <p>No tours found. <a href="<?php echo e($BASE_URL); ?>/admin/tour_new.php">Add your first tour</a></p>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Bookings Table -->
            <div class="admin-section">
                <div class="section-header">
                    <h2>Recent Bookings</h2>
                </div>
                
                <?php if (count($bookings) > 0): ?>
                    <div class="table-responsive">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Tour</th>
                                    <th>Customer</th>
                                    <th>People</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($bookings as $booking): ?>
                                    <tr>
                                        <td><?php echo e($booking['id']); ?></td>
                                        <td><?php echo e($booking['tour_title']); ?></td>
                                        <td>
                                            <?php echo e($booking['name']); ?><br>
                                            <small><?php echo e($booking['email']); ?></small>
                                        </td>
                                        <td><?php echo e($booking['people']); ?></td>
                                        <td><?php echo e(format_currency($booking['total_amount'])); ?></td>
                                        <td>
                                            <span class="status status-<?php echo strtolower($booking['status']); ?>">
                                                <?php echo e($booking['status']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo e(format_date($booking['created_at'])); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="notice notice-info">
                        <p>No bookings yet.</p>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>
</html>
