<?php
/**
 * Booking Form Page
 * Display booking form for a specific tour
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

$page_title = 'Book ' . $tour['title'];
include __DIR__ . '/includes/header.php';
?>

<div class="container">
    <div class="booking-page">
        <div class="page-header">
            <h1>Book Your Tour</h1>
            <p>Complete the form below to reserve your spot</p>
        </div>
        
        <div class="booking-layout">
            <!-- Tour Summary -->
            <div class="tour-summary">
                <h2>Tour Summary</h2>
                <div class="summary-content">
                    <h3><?php echo e($tour['title']); ?></h3>
                    <p class="location">📍 <?php echo e($tour['location']); ?></p>
                    
                    <div class="summary-details">
                        <div class="summary-item">
                            <strong>Start Date:</strong>
                            <span><?php echo e(format_date($tour['start_date'])); ?></span>
                        </div>
                        <div class="summary-item">
                            <strong>Duration:</strong>
                            <span><?php echo e($tour['duration_days']); ?> days</span>
                        </div>
                        <div class="summary-item">
                            <strong>Price per Person:</strong>
                            <span class="price"><?php echo e(format_currency($tour['price'])); ?></span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Booking Form -->
            <div class="booking-form-container">
                <h2>Your Details</h2>
                <form action="<?php echo e($BASE_URL); ?>/confirm.php" method="POST" class="booking-form" id="bookingForm">
                    <?php csrf_field(); ?>
                    <input type="hidden" name="tour_id" value="<?php echo e($tour['id']); ?>">
                    
                    <div class="form-group">
                        <label for="name">Full Name <span class="required">*</span></label>
                        <input 
                            type="text" 
                            id="name" 
                            name="name" 
                            class="form-control" 
                            required
                            placeholder="Enter your full name"
                        >
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email Address <span class="required">*</span></label>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            class="form-control" 
                            required
                            placeholder="your.email@example.com"
                        >
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Phone Number <span class="required">*</span></label>
                        <input 
                            type="tel" 
                            id="phone" 
                            name="phone" 
                            class="form-control" 
                            required
                            placeholder="+91-XXXXXXXXXX"
                            pattern="[\+]?[0-9\-\s]+"
                        >
                    </div>
                    
                    <div class="form-group">
                        <label for="people">Number of People <span class="required">*</span></label>
                        <input 
                            type="number" 
                            id="people" 
                            name="people" 
                            class="form-control" 
                            required
                            min="1"
                            max="50"
                            value="1"
                        >
                        <small class="form-text">Minimum 1 person, maximum 50 people</small>
                    </div>
                    
                    <div class="total-preview">
                        <strong>Estimated Total:</strong>
                        <span id="totalAmount"><?php echo e(format_currency($tour['price'])); ?></span>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary btn-large">Confirm Booking</button>
                        <a href="<?php echo e($BASE_URL); ?>/tour.php?id=<?php echo e($tour['id']); ?>" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Calculate total amount dynamically
document.addEventListener('DOMContentLoaded', function() {
    const peopleInput = document.getElementById('people');
    const totalAmountSpan = document.getElementById('totalAmount');
    const pricePerPerson = <?php echo $tour['price']; ?>;
    
    if (peopleInput && totalAmountSpan) {
        peopleInput.addEventListener('input', function() {
            const people = parseInt(this.value) || 1;
            const total = pricePerPerson * people;
            totalAmountSpan.textContent = '₹' + total.toLocaleString('en-IN');
        });
    }
});
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
