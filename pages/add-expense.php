<?php
/**
 * Add Expense Page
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

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_expense'])) {
        $categoryId = $_POST['category_id'] ?? '';
        $amount = $_POST['amount'] ?? '';
        $description = $_POST['description'] ?? '';
        $expenseDate = $_POST['expense_date'] ?? '';
        
        $result = addExpense($user['id'], $categoryId, $amount, $description, $expenseDate);
        
        if ($result['success']) {
            $success = $result['message'];
            // Clear form data on success
            $_POST = [];
        } else {
            $error = $result['message'];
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
    <title>Add Expense - <?php echo APP_NAME; ?></title>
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
                <a href="add-expense.php" class="nav-link active">Add + </a>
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
            <h1>Add New Expense</h1>
            <p>Record a new expense transaction</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-error">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success">
                <?php echo htmlspecialchars($success); ?>
                <a href="dashboard.php">Return to Dashboard</a> | 
                <a href="expenses.php">View All Expenses</a>
            </div>
        <?php endif; ?>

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
                                            <?php echo (isset($_POST['category_id']) && $_POST['category_id'] == $category['id']) ? 'selected' : ''; ?>>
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
                                value="<?php echo htmlspecialchars($_POST['amount'] ?? ''); ?>"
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
                            value="<?php echo htmlspecialchars($_POST['expense_date'] ?? date('Y-m-d')); ?>"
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
                        ><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" name="add_expense" class="btn btn-primary">
                            Add Expense
                        </button>
                        <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Quick Add Buttons for Common Amounts -->
        <div class="card">
            <div class="card-header">
                <h3>Quick Add</h3>
            </div>
            <div class="card-body">
                <p>Click on a common amount to quickly fill the amount field:</p>
                <div class="quick-amounts">
                    <button type="button" class="btn btn-sm btn-outline" onclick="setAmount(5.00)">$5</button>
                    <button type="button" class="btn btn-sm btn-outline" onclick="setAmount(10.00)">$10</button>
                    <button type="button" class="btn btn-sm btn-outline" onclick="setAmount(15.00)">$15</button>
                    <button type="button" class="btn btn-sm btn-outline" onclick="setAmount(20.00)">$20</button>
                    <button type="button" class="btn btn-sm btn-outline" onclick="setAmount(25.00)">$25</button>
                    <button type="button" class="btn btn-sm btn-outline" onclick="setAmount(50.00)">$50</button>
                    <button type="button" class="btn btn-sm btn-outline" onclick="setAmount(100.00)">$100</button>
                </div>
            </div>
        </div>
    </div>

    <script src="../assets/js/main.js"></script>
    <script>
        function setAmount(amount) {
            document.getElementById('amount').value = amount.toFixed(2);
        }
        
        // Auto-focus on category selection
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('category_id').focus();
        });
    </script>
</body>
</html>

