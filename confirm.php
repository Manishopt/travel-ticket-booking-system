<?php
/**
 * Booking Confirmation Handler
 * Validates booking data and creates booking record
 */

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/db.php';

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . $BASE_URL . '/tours.php');
    exit;
}

// Verify CSRF token
verify_csrf();

// Get and validate form data
$tour_id = isset($_POST['tour_id']) ? (int)$_POST['tour_id'] : 0;
$name = isset($_POST['name']) ? trim($_POST['name']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
$people = isset($_POST['people']) ? (int)$_POST['people'] : 0;

// Validation errors array
$errors = [];

// Validate tour exists
if ($tour_id <= 0) {
    $errors[] = "Invalid tour selected.";
} else {
    $stmt = $pdo->prepare("SELECT id, price FROM tours WHERE id = :id");
    $stmt->execute([':id' => $tour_id]);
    $tour = $stmt->fetch();
    
    if (!$tour) {
        $errors[] = "Tour not found.";
    }
}

// Validate name
if (empty($name)) {
    $errors[] = "Name is required.";
} elseif (strlen($name) < 2) {
    $errors[] = "Name must be at least 2 characters.";
}

// Validate email
if (empty($email)) {
    $errors[] = "Email is required.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Invalid email address.";
}

// Validate phone
if (empty($phone)) {
    $errors[] = "Phone number is required.";
} elseif (!preg_match('/^[\+]?[0-9\-\s]{10,20}$/', $phone)) {
    $errors[] = "Invalid phone number format.";
}

// Validate people count
if ($people < 1) {
    $errors[] = "Number of people must be at least 1.";
} elseif ($people > 50) {
    $errors[] = "Number of people cannot exceed 50.";
}

// If there are validation errors, display them
if (!empty($errors)) {
    http_response_code(400);
    $page_title = 'Booking Error';
    include __DIR__ . '/includes/header.php';
    ?>
    <div class="container">
        <div class="notice notice-error">
            <h2>Booking Failed</h2>
            <p>Please correct the following errors:</p>
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; ?>
            </ul>
            <a href="javascript:history.back()" class="btn btn-primary">Go Back</a>
        </div>
    </div>
    <?php
    include __DIR__ . '/includes/footer.php';
    exit;
}

// Calculate total amount
$total_amount = $tour['price'] * $people;

// Insert booking into database
try {
    $stmt = $pdo->prepare("
        INSERT INTO bookings (tour_id, name, email, phone, people, total_amount, status)
        VALUES (:tour_id, :name, :email, :phone, :people, :total_amount, 'PENDING')
    ");
    
    $stmt->execute([
        ':tour_id' => $tour_id,
        ':name' => $name,
        ':email' => $email,
        ':phone' => $phone,
        ':people' => $people,
        ':total_amount' => $total_amount
    ]);
    
    // Get the newly created booking ID
    $booking_id = $pdo->lastInsertId();
    
    // Redirect to success page
    header('Location: ' . $BASE_URL . '/success.php?id=' . $booking_id);
    exit;
    
} catch (PDOException $e) {
    // Log error and show generic message
    error_log("Booking creation failed: " . $e->getMessage());
    
    http_response_code(500);
    $page_title = 'Booking Error';
    include __DIR__ . '/includes/header.php';
    ?>
    <div class="container">
        <div class="notice notice-error">
            <h2>Booking Failed</h2>
            <p>An error occurred while processing your booking. Please try again later.</p>
            <a href="<?php echo e($BASE_URL); ?>/tours.php" class="btn btn-primary">Back to Tours</a>
        </div>
    </div>
    <?php
    include __DIR__ . '/includes/footer.php';
    exit;
}
