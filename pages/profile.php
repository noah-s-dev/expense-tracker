<?php
/**
 * User Profile Page
 */

require_once '../config/database.php';
require_once '../includes/Database.php';
require_once '../includes/functions.php';
require_once '../includes/session.php';

// Require login
require_login();

$user_id = get_current_user_id();
$db = new Database();
$errors = [];

// Get user data
try {
    $user = $db->fetch("SELECT * FROM users WHERE id = ?", [$user_id]);
    if (!$user) {
        redirect_with_message('dashboard.php', 'User not found.', 'error');
    }
} catch (Exception $e) {
    log_error("Error fetching user: " . $e->getMessage());
    redirect_with_message('dashboard.php', 'Error loading profile.', 'error');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verify CSRF token
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid request. Please try again.';
    } else {
        // Sanitize input
        $first_name = sanitize_input($_POST['first_name'] ?? '');
        $last_name = sanitize_input($_POST['last_name'] ?? '');
        $email = sanitize_input($_POST['email'] ?? '');
        $current_password = $_POST['current_password'] ?? '';
        $new_password = $_POST['new_password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';
        
        // Validate required fields
        $required_fields = ['first_name', 'last_name', 'email'];
        $field_errors = validate_required_fields($required_fields, $_POST);
        $errors = array_merge($errors, $field_errors);
        
        // Additional validation
        if (empty($errors)) {
            // Validate email
            if (!validate_email($email)) {
                $errors[] = 'Please enter a valid email address';
            }
            
            // Check if email already exists (excluding current user)
            if (!empty($email)) {
                try {
                    $existing_user = $db->fetch(
                        "SELECT id FROM users WHERE email = ? AND id != ?",
                        [$email, $user_id]
                    );
                    
                    if ($existing_user) {
                        $errors[] = 'Email address already exists';
                    }
                } catch (Exception $e) {
                    $errors[] = 'Error checking email';
                    log_error("Email check error: " . $e->getMessage());
                }
            }
            
            // Password change validation
            if (!empty($new_password)) {
                if (empty($current_password)) {
                    $errors[] = 'Current password is required to change password';
                } else {
                    // Verify current password
                    if (!verify_password($current_password, $user['password_hash'])) {
                        $errors[] = 'Current password is incorrect';
                    }
                }
                
                if (strlen($new_password) < PASSWORD_MIN_LENGTH) {
                    $errors[] = 'New password must be at least ' . PASSWORD_MIN_LENGTH . ' characters long';
                }
                
                if ($new_password !== $confirm_password) {
                    $errors[] = 'New passwords do not match';
                }
            }
        }
        
        // Update profile if no errors
        if (empty($errors)) {
            try {
                if (!empty($new_password)) {
                    // Update with new password
                    $password_hash = hash_password($new_password);
                    $updated = $db->update(
                        "UPDATE users SET first_name = ?, last_name = ?, email = ?, password_hash = ? WHERE id = ?",
                        [$first_name, $last_name, $email, $password_hash, $user_id]
                    );
                } else {
                    // Update without password change
                    $updated = $db->update(
                        "UPDATE users SET first_name = ?, last_name = ?, email = ? WHERE id = ?",
                        [$first_name, $last_name, $email, $user_id]
                    );
                }
                
                if ($updated) {
                    redirect_with_message('profile.php', 'Profile updated successfully!');
                } else {
                    $errors[] = 'Failed to update profile. Please try again.';
                }
            } catch (Exception $e) {
                $errors[] = 'Failed to update profile. Please try again.';
                log_error("Update profile error: " . $e->getMessage());
            }
        }
    }
} else {
    // Pre-fill form with existing data
    $first_name = $user['first_name'];
    $last_name = $user['last_name'];
    $email = $user['email'];
}

$csrf_token = generate_csrf_token();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - <?php echo APP_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">
                <i class="bi bi-wallet2"></i> <?php echo APP_NAME; ?>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="expenses.php">Expenses</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="categories.php">Categories</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="reports.php">Reports</a>
                    </li>
                </ul>
                
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle active" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i> <?php echo escape_html($user['first_name']); ?>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item active" href="profile.php">Profile</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <?php display_flash_message(); ?>
        
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h4 class="mb-0">
                            <i class="bi bi-person-gear"></i> My Profile
                        </h4>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    <?php foreach ($errors as $error): ?>
                                        <li><?php echo escape_html($error); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST" action="">
                            <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="first_name" class="form-label">First Name *</label>
                                    <input type="text" class="form-control" id="first_name" name="first_name" 
                                           value="<?php echo escape_html($first_name); ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="last_name" class="form-label">Last Name *</label>
                                    <input type="text" class="form-control" id="last_name" name="last_name" 
                                           value="<?php echo escape_html($last_name); ?>" required>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="email" class="form-label">Email *</label>
                                <input type="email" class="form-control" id="email" name="email" 
                                       value="<?php echo escape_html($email); ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="username" class="form-label">Username</label>
                                <input type="text" class="form-control" id="username" 
                                       value="<?php echo escape_html($user['username']); ?>" readonly>
                                <div class="form-text">Username cannot be changed</div>
                            </div>
                            
                            <hr class="my-4">
                            
                            <h5 class="mb-3">Change Password (Optional)</h5>
                            
                            <div class="mb-3">
                                <label for="current_password" class="form-label">Current Password</label>
                                <input type="password" class="form-control" id="current_password" name="current_password">
                                <div class="form-text">Required only if changing password</div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="new_password" class="form-label">New Password</label>
                                    <input type="password" class="form-control" id="new_password" name="new_password">
                                    <div class="form-text">Minimum <?php echo PASSWORD_MIN_LENGTH; ?> characters</div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="confirm_password" class="form-label">Confirm New Password</label>
                                    <input type="password" class="form-control" id="confirm_password" name="confirm_password">
                                </div>
                            </div>
                            
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-check-lg"></i> Update Profile
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                
                <!-- Account Information -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="bi bi-info-circle"></i> Account Information
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Member Since:</strong> <?php echo format_date($user['created_at'], 'F j, Y'); ?></p>
                                <p><strong>Last Updated:</strong> <?php echo format_date($user['updated_at'], 'F j, Y g:i A'); ?></p>
                            </div>
                            <div class="col-md-6">
                                <?php
                                try {
                                    $stats = $db->fetch(
                                        "SELECT COUNT(*) as expense_count, COALESCE(SUM(amount), 0) as total_spent FROM expenses WHERE user_id = ?",
                                        [$user_id]
                                    );
                                    $category_count = $db->fetch(
                                        "SELECT COUNT(*) as count FROM categories WHERE user_id = ?",
                                        [$user_id]
                                    )['count'];
                                } catch (Exception $e) {
                                    $stats = ['expense_count' => 0, 'total_spent' => 0];
                                    $category_count = 0;
                                }
                                ?>
                                <p><strong>Total Expenses:</strong> <?php echo $stats['expense_count']; ?></p>
                                <p><strong>Total Spent:</strong> <?php echo format_currency($stats['total_spent']); ?></p>
                                <p><strong>Custom Categories:</strong> <?php echo $category_count; ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

