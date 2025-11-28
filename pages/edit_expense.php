<?php
/**
 * Edit Expense Page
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
$expense_id = intval($_GET['id'] ?? 0);

// Get expense data
try {
    $expense = $db->fetch(
        "SELECT * FROM expenses WHERE id = ? AND user_id = ?",
        [$expense_id, $user_id]
    );
    
    if (!$expense) {
        redirect_with_message('expenses.php', 'Expense not found.', 'error');
    }
    
    // Get user's categories
    $categories = $db->fetchAll(
        "SELECT * FROM categories WHERE user_id = ? OR is_default = 1 ORDER BY name",
        [$user_id]
    );
} catch (Exception $e) {
    log_error("Error fetching expense: " . $e->getMessage());
    redirect_with_message('expenses.php', 'Error loading expense.', 'error');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verify CSRF token
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid request. Please try again.';
    } else {
        // Sanitize input
        $amount = sanitize_input($_POST['amount'] ?? '');
        $description = sanitize_input($_POST['description'] ?? '');
        $notes = sanitize_input($_POST['notes'] ?? '');
        $category_id = sanitize_input($_POST['category_id'] ?? '');
        $expense_date = sanitize_input($_POST['expense_date'] ?? '');
        
        // Validate required fields
        $required_fields = ['amount', 'description', 'category_id', 'expense_date'];
        $field_errors = validate_required_fields($required_fields, $_POST);
        $errors = array_merge($errors, $field_errors);
        
        // Additional validation
        if (empty($errors)) {
            // Validate amount
            if (!is_numeric($amount) || $amount <= 0) {
                $errors[] = 'Amount must be a positive number';
            }
            
            // Validate date
            if (!strtotime($expense_date)) {
                $errors[] = 'Please enter a valid date';
            }
            
            // Validate category belongs to user
            if (!empty($category_id)) {
                try {
                    $category = $db->fetch(
                        "SELECT id FROM categories WHERE id = ? AND (user_id = ? OR is_default = 1)",
                        [$category_id, $user_id]
                    );
                    
                    if (!$category) {
                        $errors[] = 'Invalid category selected';
                    }
                } catch (Exception $e) {
                    $errors[] = 'Error validating category';
                    log_error("Category validation error: " . $e->getMessage());
                }
            }
        }
        
        // Update expense if no errors
        if (empty($errors)) {
            try {
                $updated = $db->update(
                    "UPDATE expenses SET category_id = ?, amount = ?, description = ?, notes = ?, expense_date = ? WHERE id = ? AND user_id = ?",
                    [$category_id, $amount, $description, $notes, $expense_date, $expense_id, $user_id]
                );
                
                if ($updated) {
                    redirect_with_message('expenses.php', 'Expense updated successfully!');
                } else {
                    $errors[] = 'Failed to update expense. Please try again.';
                }
            } catch (Exception $e) {
                $errors[] = 'Failed to update expense. Please try again.';
                log_error("Update expense error: " . $e->getMessage());
            }
        }
    }
} else {
    // Pre-fill form with existing data
    $amount = $expense['amount'];
    $description = $expense['description'];
    $notes = $expense['notes'];
    $category_id = $expense['category_id'];
    $expense_date = $expense['expense_date'];
}

$csrf_token = generate_csrf_token();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Expense - <?php echo APP_NAME; ?></title>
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
            <div class="col-md-8 col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <h4 class="mb-0">
                            <i class="bi bi-pencil-square"></i> Edit Expense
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
                                    <label for="amount" class="form-label">Amount *</label>
                                    <div class="input-group">
                                        <span class="input-group-text">$</span>
                                        <input type="number" class="form-control" id="amount" name="amount" 
                                               step="0.01" min="0.01" value="<?php echo escape_html($amount); ?>" required>
                                    </div>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="expense_date" class="form-label">Date *</label>
                                    <input type="date" class="form-control" id="expense_date" name="expense_date" 
                                           value="<?php echo escape_html($expense_date); ?>" required>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="category_id" class="form-label">Category *</label>
                                <select class="form-select" id="category_id" name="category_id" required>
                                    <option value="">Select a category</option>
                                    <?php foreach ($categories as $category): ?>
                                        <option value="<?php echo $category['id']; ?>" 
                                                <?php echo ($category_id == $category['id']) ? 'selected' : ''; ?>>
                                            <?php echo escape_html($category['name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label for="description" class="form-label">Description *</label>
                                <input type="text" class="form-control" id="description" name="description" 
                                       value="<?php echo escape_html($description); ?>" 
                                       placeholder="Brief description of the expense" required>
                            </div>
                            
                            <div class="mb-4">
                                <label for="notes" class="form-label">Notes (Optional)</label>
                                <textarea class="form-control" id="notes" name="notes" rows="3" 
                                          placeholder="Additional details about this expense"><?php echo escape_html($notes); ?></textarea>
                            </div>
                            
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="expenses.php" class="btn btn-secondary">Cancel</a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-check-lg"></i> Update Expense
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

