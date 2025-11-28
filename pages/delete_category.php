<?php
/**
 * Delete Category Page
 */

require_once '../config/database.php';
require_once '../includes/Database.php';
require_once '../includes/functions.php';
require_once '../includes/session.php';

// Require login
require_login();

$user_id = get_current_user_id();
$db = new Database();
$category_id = intval($_GET['id'] ?? 0);

// Get category data
try {
    $category = $db->fetch(
        "SELECT c.*, COUNT(e.id) as expense_count 
         FROM categories c 
         LEFT JOIN expenses e ON c.id = e.category_id 
         WHERE c.id = ? AND c.user_id = ? 
         GROUP BY c.id",
        [$category_id, $user_id]
    );
    
    if (!$category) {
        redirect_with_message('categories.php', 'Category not found.', 'error');
    }
    
    // Check if category has expenses
    if ($category['expense_count'] > 0) {
        redirect_with_message('categories.php', 'Cannot delete category that has expenses. Please reassign or delete the expenses first.', 'error');
    }
} catch (Exception $e) {
    log_error("Error fetching category: " . $e->getMessage());
    redirect_with_message('categories.php', 'Error loading category.', 'error');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verify CSRF token
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid request. Please try again.';
    } else {
        // Confirm deletion
        if (isset($_POST['confirm_delete'])) {
            try {
                $deleted = $db->delete(
                    "DELETE FROM categories WHERE id = ? AND user_id = ?",
                    [$category_id, $user_id]
                );
                
                if ($deleted) {
                    redirect_with_message('categories.php', 'Category deleted successfully!');
                } else {
                    $errors[] = 'Failed to delete category. Please try again.';
                }
            } catch (Exception $e) {
                $errors[] = 'Failed to delete category. Please try again.';
                log_error("Delete category error: " . $e->getMessage());
            }
        } else {
            redirect_with_message('categories.php', 'Deletion cancelled.');
        }
    }
}

$csrf_token = generate_csrf_token();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Category - <?php echo APP_NAME; ?></title>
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
                        <a class="nav-link active" href="categories.php">Categories</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="reports.php">Reports</a>
                    </li>
                </ul>
                
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card border-danger">
                    <div class="card-header bg-danger text-white">
                        <h4 class="mb-0">
                            <i class="bi bi-exclamation-triangle"></i> Delete Category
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
                        
                        <div class="alert alert-warning">
                            <strong>Warning:</strong> This action cannot be undone. Are you sure you want to delete this category?
                        </div>
                        
                        <!-- Category Details -->
                        <div class="card mb-4">
                            <div class="card-body">
                                <h6 class="card-title">Category Details</h6>
                                <div class="row mb-2">
                                    <div class="col-sm-4"><strong>Name:</strong></div>
                                    <div class="col-sm-8">
                                        <span class="badge me-2" style="background-color: <?php echo escape_html($category['color']); ?>; width: 20px; height: 20px;"></span>
                                        <?php echo escape_html($category['name']); ?>
                                    </div>
                                </div>
                                <?php if (!empty($category['description'])): ?>
                                    <div class="row mb-2">
                                        <div class="col-sm-4"><strong>Description:</strong></div>
                                        <div class="col-sm-8"><?php echo escape_html($category['description']); ?></div>
                                    </div>
                                <?php endif; ?>
                                <div class="row">
                                    <div class="col-sm-4"><strong>Expenses:</strong></div>
                                    <div class="col-sm-8">
                                        <span class="badge bg-secondary"><?php echo $category['expense_count']; ?> expenses</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <form method="POST" action="">
                            <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                            
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="categories.php" class="btn btn-secondary">Cancel</a>
                                <button type="submit" name="confirm_delete" value="1" class="btn btn-danger">
                                    <i class="bi bi-trash"></i> Delete Category
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

