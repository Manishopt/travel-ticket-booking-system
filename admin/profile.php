<?php
/**
 * Admin Profile Page
 * Change password functionality
 */

require_once __DIR__ . '/_guard.php';
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/db.php';

$success = '';
$error = '';

// Handle password change
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    
    $current_password = isset($_POST['current_password']) ? $_POST['current_password'] : '';
    $new_password = isset($_POST['new_password']) ? $_POST['new_password'] : '';
    $confirm_password = isset($_POST['confirm_password']) ? $_POST['confirm_password'] : '';
    
    // Validation
    if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
        $error = "All fields are required.";
    } elseif (strlen($new_password) < 6) {
        $error = "New password must be at least 6 characters.";
    } elseif ($new_password !== $confirm_password) {
        $error = "New passwords do not match.";
    } else {
        // Verify current password
        $stmt = $pdo->prepare("SELECT password_hash FROM admins WHERE id = :id");
        $stmt->execute([':id' => $_SESSION['admin_id']]);
        $admin = $stmt->fetch();
        
        if (!password_verify($current_password, $admin['password_hash'])) {
            $error = "Current password is incorrect.";
        } else {
            // Update password
            $new_hash = password_hash($new_password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE admins SET password_hash = :hash WHERE id = :id");
            $stmt->execute([
                ':hash' => $new_hash,
                ':id' => $_SESSION['admin_id']
            ]);
            
            $success = "Password changed successfully!";
        }
    }
}

$page_title = 'Profile';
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
                <a href="<?php echo e($BASE_URL); ?>/admin/tour_new.php">➕ Add Tour</a>
                <a href="<?php echo e($BASE_URL); ?>/admin/profile.php" class="active">👤 Profile</a>
                <a href="<?php echo e($BASE_URL); ?>/admin/logout.php">🚪 Logout</a>
            </nav>
            <div class="sidebar-footer">
                <a href="<?php echo e($BASE_URL); ?>/index.php" target="_blank">← View Website</a>
            </div>
        </aside>
        
        <main class="admin-content">
            <div class="admin-header">
                <h1>Profile Settings</h1>
            </div>
            
            <?php if (!empty($success)): ?>
                <div class="notice notice-success">
                    <?php echo e($success); ?>
                </div>
            <?php endif; ?>
            
            <?php if (!empty($error)): ?>
                <div class="notice notice-error">
                    <?php echo e($error); ?>
                </div>
            <?php endif; ?>
            
            <div class="admin-section">
                <h2>Change Password</h2>
                <form action="<?php echo e($BASE_URL); ?>/admin/profile.php" method="POST" class="admin-form">
                    <?php csrf_field(); ?>
                    
                    <div class="form-group">
                        <label for="current_password">Current Password <span class="required">*</span></label>
                        <input 
                            type="password" 
                            id="current_password" 
                            name="current_password" 
                            class="form-control" 
                            required
                        >
                    </div>
                    
                    <div class="form-group">
                        <label for="new_password">New Password <span class="required">*</span></label>
                        <input 
                            type="password" 
                            id="new_password" 
                            name="new_password" 
                            class="form-control" 
                            required
                            minlength="6"
                        >
                        <small class="form-text">Minimum 6 characters</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="confirm_password">Confirm New Password <span class="required">*</span></label>
                        <input 
                            type="password" 
                            id="confirm_password" 
                            name="confirm_password" 
                            class="form-control" 
                            required
                            minlength="6"
                        >
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Update Password</button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>
