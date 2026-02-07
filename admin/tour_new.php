<?php
/**
 * Add New Tour Page
 * Form to create a new tour package
 */

require_once __DIR__ . '/_guard.php';
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/db.php';

$success = '';
$error = '';
$form_data = [
    'title' => '',
    'location' => '',
    'start_date' => '',
    'duration_days' => 3,
    'price' => '',
    'description' => ''
];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verify CSRF token
    verify_csrf();
    
    // Get form data
    $form_data['title'] = isset($_POST['title']) ? trim($_POST['title']) : '';
    $form_data['location'] = isset($_POST['location']) ? trim($_POST['location']) : '';
    $form_data['start_date'] = isset($_POST['start_date']) ? trim($_POST['start_date']) : '';
    $form_data['duration_days'] = isset($_POST['duration_days']) ? (int)$_POST['duration_days'] : 3;
    $form_data['price'] = isset($_POST['price']) ? (int)$_POST['price'] : 0;
    $form_data['description'] = isset($_POST['description']) ? trim($_POST['description']) : '';
    
    // Validation
    $errors = [];
    
    if (empty($form_data['title'])) {
        $errors[] = "Title is required.";
    } elseif (strlen($form_data['title']) < 3) {
        $errors[] = "Title must be at least 3 characters.";
    }
    
    if (empty($form_data['location'])) {
        $errors[] = "Location is required.";
    }
    
    if (empty($form_data['start_date'])) {
        $errors[] = "Start date is required.";
    } elseif (strtotime($form_data['start_date']) < strtotime('today')) {
        $errors[] = "Start date must be today or in the future.";
    }
    
    if ($form_data['duration_days'] < 1) {
        $errors[] = "Duration must be at least 1 day.";
    } elseif ($form_data['duration_days'] > 365) {
        $errors[] = "Duration cannot exceed 365 days.";
    }
    
    if ($form_data['price'] < 1) {
        $errors[] = "Price must be greater than 0.";
    }
    
    if (empty($form_data['description'])) {
        $errors[] = "Description is required.";
    } elseif (strlen($form_data['description']) < 20) {
        $errors[] = "Description must be at least 20 characters.";
    }
    
    if (!empty($errors)) {
        $error = implode('<br>', $errors);
    } else {
        // Insert tour
        try {
            $stmt = $pdo->prepare("
                INSERT INTO tours (title, location, start_date, duration_days, price, description)
                VALUES (:title, :location, :start_date, :duration_days, :price, :description)
            ");
            
            $stmt->execute([
                ':title' => $form_data['title'],
                ':location' => $form_data['location'],
                ':start_date' => $form_data['start_date'],
                ':duration_days' => $form_data['duration_days'],
                ':price' => $form_data['price'],
                ':description' => $form_data['description']
            ]);
            
            $success = "Tour added successfully!";
            
            // Reset form
            $form_data = [
                'title' => '',
                'location' => '',
                'start_date' => '',
                'duration_days' => 3,
                'price' => '',
                'description' => ''
            ];
            
        } catch (PDOException $e) {
            error_log("Tour creation failed: " . $e->getMessage());
            $error = "Failed to add tour. Please try again.";
        }
    }
}

$page_title = 'Add New Tour';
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
                <a href="<?php echo e($BASE_URL); ?>/admin/dashboard.php">📊 Dashboard</a>
                <a href="<?php echo e($BASE_URL); ?>/admin/tour_new.php" class="active">➕ Add Tour</a>
                <a href="<?php echo e($BASE_URL); ?>/admin/profile.php">👤 Profile</a>
                <a href="<?php echo e($BASE_URL); ?>/admin/logout.php">🚪 Logout</a>
            </nav>
            <div class="sidebar-footer">
                <a href="<?php echo e($BASE_URL); ?>/index.php" target="_blank">← View Website</a>
            </div>
        </aside>
        
        <main class="admin-content">
            <div class="admin-header">
                <h1>Add New Tour</h1>
            </div>
            
            <?php if (!empty($success)): ?>
                <div class="notice notice-success">
                    <?php echo e($success); ?>
                    <a href="<?php echo e($BASE_URL); ?>/admin/dashboard.php">View all tours</a>
                </div>
            <?php endif; ?>
            
            <?php if (!empty($error)): ?>
                <div class="notice notice-error">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <div class="admin-section">
                <form action="<?php echo e($BASE_URL); ?>/admin/tour_new.php" method="POST" class="admin-form">
                    <?php csrf_field(); ?>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="title">Tour Title <span class="required">*</span></label>
                            <input 
                                type="text" 
                                id="title" 
                                name="title" 
                                class="form-control" 
                                required
                                value="<?php echo e($form_data['title']); ?>"
                                placeholder="e.g., Goa Beach Paradise"
                            >
                        </div>
                        
                        <div class="form-group">
                            <label for="location">Location <span class="required">*</span></label>
                            <input 
                                type="text" 
                                id="location" 
                                name="location" 
                                class="form-control" 
                                required
                                value="<?php echo e($form_data['location']); ?>"
                                placeholder="e.g., Goa"
                            >
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="start_date">Start Date <span class="required">*</span></label>
                            <input 
                                type="date" 
                                id="start_date" 
                                name="start_date" 
                                class="form-control" 
                                required
                                value="<?php echo e($form_data['start_date']); ?>"
                                min="<?php echo date('Y-m-d'); ?>"
                            >
                        </div>
                        
                        <div class="form-group">
                            <label for="duration_days">Duration (Days) <span class="required">*</span></label>
                            <input 
                                type="number" 
                                id="duration_days" 
                                name="duration_days" 
                                class="form-control" 
                                required
                                value="<?php echo e($form_data['duration_days']); ?>"
                                min="1"
                                max="365"
                            >
                        </div>
                        
                        <div class="form-group">
                            <label for="price">Price per Person (₹) <span class="required">*</span></label>
                            <input 
                                type="number" 
                                id="price" 
                                name="price" 
                                class="form-control" 
                                required
                                value="<?php echo e($form_data['price']); ?>"
                                min="1"
                                placeholder="e.g., 15000"
                            >
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Description <span class="required">*</span></label>
                        <textarea 
                            id="description" 
                            name="description" 
                            class="form-control" 
                            required
                            rows="6"
                            placeholder="Describe the tour package, attractions, activities, and what's included..."
                        ><?php echo e($form_data['description']); ?></textarea>
                        <small class="form-text">Minimum 20 characters</small>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Add Tour</button>
                        <a href="<?php echo e($BASE_URL); ?>/admin/dashboard.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>
