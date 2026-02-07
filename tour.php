<?php
/**
 * Tour Details Page
 * Display full information about a specific tour
 */

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/db.php';

// Get tour ID from query string
$tour_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($tour_id <= 0) {
    header('Location: ' . $BASE_URL . '/tours.php');
    exit;
}

// Fetch tour details
$stmt = $pdo->prepare("SELECT * FROM tours WHERE id = :id");
$stmt->execute([':id' => $tour_id]);
$tour = $stmt->fetch();

// If tour not found, redirect to tours page
if (!$tour) {
    header('Location: ' . $BASE_URL . '/tours.php');
    exit;
}

$page_title = $tour['title'];
include __DIR__ . '/includes/header.php';
?>

<div class="container">
    <div class="tour-detail">
        <div class="tour-detail-header">
            <h1><?php echo e($tour['title']); ?></h1>
            <p class="location">📍 <?php echo e($tour['location']); ?></p>
        </div>
        
        <div class="tour-detail-content">
            <div class="tour-info">
                <h2>Tour Information</h2>
                
                <div class="info-grid">
                    <div class="info-item">
                        <strong>📅 Start Date</strong>
                        <span><?php echo e(format_date($tour['start_date'])); ?></span>
                    </div>
                    
                    <div class="info-item">
                        <strong>⏱️ Duration</strong>
                        <span><?php echo e($tour['duration_days']); ?> days</span>
                    </div>
                    
                    <div class="info-item">
                        <strong>💰 Price per Person</strong>
                        <span class="price-large"><?php echo e(format_currency($tour['price'])); ?></span>
                    </div>
                </div>
                
                <div class="description-section">
                    <h3>About This Tour</h3>
                    <p><?php echo e($tour['description']); ?></p>
                </div>
                
                <div class="booking-section">
                    <a href="<?php echo e($BASE_URL); ?>/book.php?id=<?php echo e($tour['id']); ?>" class="btn btn-primary btn-large">
                        Book Now
                    </a>
                    <a href="<?php echo e($BASE_URL); ?>/tours.php" class="btn btn-secondary">
                        Back to Tours
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
