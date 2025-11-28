<?php
/**
 * Delete Expense Page
 */

require_once '../config/database.php';
require_once '../includes/Database.php';
require_once '../includes/functions.php';
require_once '../includes/session.php';

// Require login
require_login();

$user_id = get_current_user_id();
$db = new Database();
$expense_id = intval($_GET['id'] ?? 0);

// Get expense data
try {
    $expense = $db->fetch(
        "SELECT e.*, c.name as category_name FROM expenses e 
         JOIN categories c ON e.category_id = c.id 
         WHERE e.id = ? AND e.user_id = ?",
        [$expense_id, $user_id]
    );
    
    if (!$expense) {
        redirect_with_message('expenses.php', 'Expense not found.', 'error');
    }
} catch (Exception $e) {
    log_error("Error fetching expense: " . $e->getMessage());
    redirect_with_message('expenses.php', 'Error loading expense.', 'error');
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
                    "DELETE FROM expenses WHERE id = ? AND user_id = ?",
                    [$expense_id, $user_id]
                );
                
                if ($deleted) {
                    redirect_with_message('expenses.php', 'Expense deleted successfully!');
                } else {
                    $errors[] = 'Failed to delete expense. Please try again.';
                }
            } catch (Exception $e) {
                $errors[] = 'Failed to delete expense. Please try again.';
                log_error("Delete expense error: " . $e->getMessage());
            }
        } else {
            redirect_with_message('expenses.php', 'Deletion cancelled.');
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
    <title>Delete Expense - <?php echo APP_NAME; ?></title>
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
                        <a class="nav-link active" href="expenses.php">Expenses</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="categories.php">Categories</a>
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
                            <i class="bi bi-exclamation-triangle"></i> Delete Expense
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
                            <strong>Warning:</strong> This action cannot be undone. Are you sure you want to delete this expense?
                        </div>
                        
                        <!-- Expense Details -->
                        <div class="card mb-4">
                            <div class="card-body">
                                <h6 class="card-title">Expense Details</h6>
                                <div class="row">
                                    <div class="col-sm-4"><strong>Date:</strong></div>
                                    <div class="col-sm-8"><?php echo format_date($expense['expense_date']); ?></div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-4"><strong>Description:</strong></div>
                                    <div class="col-sm-8"><?php echo escape_html($expense['description']); ?></div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-4"><strong>Category:</strong></div>
                                    <div class="col-sm-8"><?php echo escape_html($expense['category_name']); ?></div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-4"><strong>Amount:</strong></div>
                                    <div class="col-sm-8 fw-bold text-danger"><?php echo format_currency($expense['amount']); ?></div>
                                </div>
                                <?php if (!empty($expense['notes'])): ?>
                                    <div class="row">
                                        <div class="col-sm-4"><strong>Notes:</strong></div>
                                        <div class="col-sm-8"><?php echo escape_html($expense['notes']); ?></div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <form method="POST" action="">
                            <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                            
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="expenses.php" class="btn btn-secondary">Cancel</a>
                                <button type="submit" name="confirm_delete" value="1" class="btn btn-danger">
                                    <i class="bi bi-trash"></i> Delete Expense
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

