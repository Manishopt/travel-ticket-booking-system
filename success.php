<?php
/**
 * Booking Success Page
 * Display booking confirmation and details
 */

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/db.php';

// Get booking ID from query string
$booking_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($booking_id <= 0) {
    header('Location: ' . $BASE_URL . '/tours.php');
    exit;
}

// Fetch booking details with tour information
$stmt = $pdo->prepare("
    SELECT 
        b.*,
        t.title as tour_title,
        t.location,
        t.start_date,
        t.duration_days
    FROM bookings b
    JOIN tours t ON b.tour_id = t.id
    WHERE b.id = :id
");
$stmt->execute([':id' => $booking_id]);
$booking = $stmt->fetch();

// If booking not found, redirect to tours page
if (!$booking) {
    header('Location: ' . $BASE_URL . '/tours.php');
    exit;
}

$page_title = 'Booking Confirmed';
include __DIR__ . '/includes/header.php';
?>

<div class="container">
    <div class="success-page">
        <div class="success-header">
            <div class="success-icon">✓</div>
            <h1>Booking Confirmed!</h1>
            <p>Thank you for your booking. We've received your request.</p>
        </div>
        
        <div class="booking-summary">
            <h2>Booking Details</h2>
            
            <div class="summary-grid">
                <div class="summary-item">
                    <strong>Booking ID:</strong>
                    <span class="booking-id">#<?php echo e($booking['id']); ?></span>
                </div>
                
                <div class="summary-item">
                    <strong>Status:</strong>
                    <span class="status status-<?php echo strtolower($booking['status']); ?>">
                        <?php echo e($booking['status']); ?>
                    </span>
                </div>
                
                <div class="summary-item">
                    <strong>Booking Date:</strong>
                    <span><?php echo e(format_date($booking['created_at'])); ?></span>
                </div>
            </div>
            
            <h3>Tour Information</h3>
            <div class="summary-grid">
                <div class="summary-item">
                    <strong>Tour:</strong>
                    <span><?php echo e($booking['tour_title']); ?></span>
                </div>
                
                <div class="summary-item">
                    <strong>Location:</strong>
                    <span>📍 <?php echo e($booking['location']); ?></span>
                </div>
                
                <div class="summary-item">
                    <strong>Start Date:</strong>
                    <span><?php echo e(format_date($booking['start_date'])); ?></span>
                </div>
                
                <div class="summary-item">
                    <strong>Duration:</strong>
                    <span><?php echo e($booking['duration_days']); ?> days</span>
                </div>
            </div>
            
            <h3>Customer Information</h3>
            <div class="summary-grid">
                <div class="summary-item">
                    <strong>Name:</strong>
                    <span><?php echo e($booking['name']); ?></span>
                </div>
                
                <div class="summary-item">
                    <strong>Email:</strong>
                    <span><?php echo e($booking['email']); ?></span>
                </div>
                
                <div class="summary-item">
                    <strong>Phone:</strong>
                    <span><?php echo e($booking['phone']); ?></span>
                </div>
                
                <div class="summary-item">
                    <strong>Number of People:</strong>
                    <span><?php echo e($booking['people']); ?></span>
                </div>
            </div>
            
            <div class="total-amount">
                <strong>Total Amount:</strong>
                <span class="amount"><?php echo e(format_currency($booking['total_amount'])); ?></span>
            </div>
        </div>
        
        <?php if ($booking['status'] === 'PENDING'): ?>
        <div class="notice notice-info">
            <h3>Next Steps</h3>
            <p>Your booking is currently <strong>PENDING</strong>. To complete your reservation:</p>
            <ol>
                <li>You will receive a confirmation email at <strong><?php echo e($booking['email']); ?></strong></li>
                <li>Complete the payment to confirm your booking</li>
                <li>Once payment is received, your booking status will be updated to <strong>PAID</strong></li>
            </ol>
            
            <!-- Developer Note: Razorpay Integration -->
            <!-- 
                RAZORPAY INTEGRATION POINT:
                
                To integrate Razorpay payment gateway:
                1. Add Razorpay checkout button here
                2. Pass booking_id (<?php echo $booking['id']; ?>) and total_amount (<?php echo $booking['total_amount']; ?>)
                3. Create a webhook handler (e.g., /webhooks/razorpay.php)
                4. On successful payment webhook, update booking status:
                   UPDATE bookings SET status = 'PAID' WHERE id = :booking_id
                5. Send confirmation email to customer
                
                Example Razorpay button:
                <button id="rzp-button" class="btn btn-primary btn-large">Pay Now</button>
            -->
        </div>
        <?php endif; ?>
        
        <div class="success-actions">
            <a href="<?php echo e($BASE_URL); ?>/tours.php" class="btn btn-primary">Browse More Tours</a>
            <a href="<?php echo e($BASE_URL); ?>/index.php" class="btn btn-secondary">Back to Home</a>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
