<?php
/**
 * Admin Login Page
 * Handles admin authentication
 */

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/db.php';

// If already logged in, redirect to dashboard
if (isset($_SESSION['admin_id'])) {
    header('Location: ' . $BASE_URL . '/admin/dashboard.php');
    exit;
}

$error = '';
$email = '';

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verify CSRF token
    verify_csrf();
    
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    
    // Validate inputs
    if (empty($email) || empty($password)) {
        $error = "Email and password are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } else {
        // Check credentials
        $stmt = $pdo->prepare("SELECT id, email, password_hash FROM admins WHERE email = :email");
        $stmt->execute([':email' => $email]);
        $admin = $stmt->fetch();
        
        if ($admin && password_verify($password, $admin['password_hash'])) {
            // Login successful
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_email'] = $admin['email'];
            $_SESSION['admin_verified'] = true;
            
            // Redirect to dashboard
            header('Location: ' . $BASE_URL . '/admin/dashboard.php');
            exit;
        } else {
            $error = "Invalid email or password.";
        }
    }
}

$page_title = 'Admin Login';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($page_title); ?> - Travel Booking System</title>
    <link rel="stylesheet" href="<?php echo e($BASE_URL); ?>/assets/css/style.css">
</head>
<body>
    <div class="login-page">
        <div class="login-container">
            <div class="login-header">
                <h1>🔐 Admin Login</h1>
                <p>Travel Booking System</p>
            </div>
            
            <?php if (!empty($error)): ?>
                <div class="notice notice-error">
                    <?php echo e($error); ?>
                </div>
            <?php endif; ?>
            
            <form action="<?php echo e($BASE_URL); ?>/admin/login.php" method="POST" class="login-form">
                <?php csrf_field(); ?>
                
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        class="form-control" 
                        required
                        value="<?php echo e($email); ?>"
                        placeholder="admin@example.com"
                        autofocus
                    >
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        class="form-control" 
                        required
                        placeholder="Enter your password"
                    >
                </div>
                
                <button type="submit" class="btn btn-primary btn-block">Login</button>
            </form>
            
            <div class="login-footer">
                <a href="<?php echo e($BASE_URL); ?>/index.php">← Back to Website</a>
            </div>
        </div>
    </div>
</body>
</html>
