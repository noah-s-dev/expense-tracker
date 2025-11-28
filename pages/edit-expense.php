<?php
/**
 * Edit Expense Page
 * Personal Expense Tracker Application
 */

require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/expenses.php';

// Require login
requireLogin();

$user = getCurrentUser();
$categories = getCategories();

$error = '';
$success = '';
$expense = null;

// Get expense ID from URL
$expenseId = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($expenseId <= 0) {
    header('Location: expenses.php');
    exit();
}

// Get expense data
$expense = getExpense($expenseId, $user['id']);

if (!$expense) {
    $error = 'Expense not found or you do not have permission to edit it.';
} else {
    // Handle form submission
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (isset($_POST['update_expense'])) {
            $categoryId = $_POST['category_id'] ?? '';
            $amount = $_POST['amount'] ?? '';
            $description = $_POST['description'] ?? '';
            $expenseDate = $_POST['expense_date'] ?? '';
            
            $result = updateExpense($expenseId, $user['id'], $categoryId, $amount, $description, $expenseDate);
            
            if ($result['success']) {
                $success = $result['message'];
                // Refresh expense data
                $expense = getExpense($expenseId, $user['id']);
            } else {
                $error = $result['message'];
            }
        }
    }
}

// Handle logout
if (isset($_GET['logout'])) {
    logoutUser();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Expense - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-brand">
                <h2><?php echo APP_NAME; ?></h2>
            </div>
            <div class="nav-menu">
                <a href="dashboard.php" class="nav-link">Dashboard</a>
                <a href="expenses.php" class="nav-link">Expenses</a>
                <a href="add-expense.php" class="nav-link">Add Expense</a>
                <a href="reports.php" class="nav-link">Reports</a>
                <div class="nav-user">
                    <span>Welcome, <?php echo htmlspecialchars($user['username']); ?></span>
                    <a href="?logout=1" class="nav-link">Logout</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="page-header">
            <h1>Edit Expense</h1>
            <div class="page-actions">
                <a href="expenses.php" class="btn btn-secondary">Back to Expenses</a>
            </div>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-error">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success">
                <?php echo htmlspecialchars($success); ?>
                <a href="expenses.php">Return to Expenses</a> | 
                <a href="dashboard.php">Go to Dashboard</a>
            </div>
        <?php endif; ?>

        <?php if ($expense): ?>
        <div class="card">
            <div class="card-header">
                <h3>Expense Details</h3>
            </div>
            <div class="card-body">
                <form method="POST" class="expense-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="category_id">Category *</label>
                            <select id="category_id" name="category_id" required>
                                <option value="">Select a category</option>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?php echo $category['id']; ?>" 
                                            <?php echo ($expense['category_id'] == $category['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($category['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="amount">Amount *</label>
                            <input 
                                type="number" 
                                id="amount" 
                                name="amount" 
                                step="0.01" 
                                min="0.01" 
                                required 
                                value="<?php echo htmlspecialchars($expense['amount']); ?>"
                                placeholder="0.00"
                            >
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="expense_date">Date *</label>
                        <input 
                            type="date" 
                            id="expense_date" 
                            name="expense_date" 
                            required 
                            value="<?php echo htmlspecialchars($expense['expense_date']); ?>"
                            max="<?php echo date('Y-m-d'); ?>"
                        >
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea 
                            id="description" 
                            name="description" 
                            rows="3" 
                            placeholder="Optional description of the expense"
                        ><?php echo htmlspecialchars($expense['description']); ?></textarea>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" name="update_expense" class="btn btn-primary">
                            Update Expense
                        </button>
                        <a href="expenses.php" class="btn btn-secondary">Cancel</a>
                        <a href="expenses.php?delete=<?php echo $expense['id']; ?>" 
                           class="btn btn-danger"
                           onclick="return confirm('Are you sure you want to delete this expense?')">
                            Delete Expense
                        </a>
                    </div>
                </form>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <script src="../assets/js/main.js"></script>
</body>
</html>

