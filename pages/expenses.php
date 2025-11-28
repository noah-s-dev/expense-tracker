<?php
/**
 * Expenses Listing Page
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

// Handle delete action
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $result = deleteExpense($_GET['delete'], $user['id']);
    if ($result['success']) {
        $success = $result['message'];
    } else {
        $error = $result['message'];
    }
}

// Get filter parameters
$filters = [];
if (!empty($_GET['category'])) {
    $filters['category_id'] = $_GET['category'];
}
if (!empty($_GET['date_from'])) {
    $filters['date_from'] = $_GET['date_from'];
}
if (!empty($_GET['date_to'])) {
    $filters['date_to'] = $_GET['date_to'];
}

// Pagination
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$limit = 20;
$offset = ($page - 1) * $limit;
$filters['limit'] = $limit;
$filters['offset'] = $offset;

// Get expenses
$expenses = getExpenses($user['id'], $filters);

// Get total for pagination (without limit)
$totalFilters = $filters;
unset($totalFilters['limit'], $totalFilters['offset']);
$allExpenses = getExpenses($user['id'], $totalFilters);
$totalExpenses = count($allExpenses);
$totalPages = ceil($totalExpenses / $limit);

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
    <title>Expenses - <?php echo APP_NAME; ?></title>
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
                <a href="expenses.php" class="nav-link active">Expenses</a>
                <a href="add-expense.php" class="nav-link">Add + </a>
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
            <h1>All Expenses</h1>
            <div class="page-actions">
                <a href="add-expense.php" class="btn btn-primary">Add New Expense</a>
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
            </div>
        <?php endif; ?>

        <!-- Filters -->
        <div class="card">
            <div class="card-header">
                <h3>Filter Expenses</h3>
            </div>
            <div class="card-body">
                <form method="GET" class="filter-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="category">Category</label>
                            <select id="category" name="category">
                                <option value="">All Categories</option>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?php echo $category['id']; ?>" 
                                            <?php echo (isset($_GET['category']) && $_GET['category'] == $category['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($category['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="date_from">From Date</label>
                            <input 
                                type="date" 
                                id="date_from" 
                                name="date_from" 
                                value="<?php echo htmlspecialchars($_GET['date_from'] ?? ''); ?>"
                            >
                        </div>
                        
                        <div class="form-group">
                            <label for="date_to">To Date</label>
                            <input 
                                type="date" 
                                id="date_to" 
                                name="date_to" 
                                value="<?php echo htmlspecialchars($_GET['date_to'] ?? ''); ?>"
                            >
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Apply Filters</button>
                        <a href="expenses.php" class="btn btn-secondary">Clear Filters</a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Expenses List -->
        <div class="card">
            <div class="card-header">
                <h3>
                    Expenses 
                    <?php if ($totalExpenses > 0): ?>
                        (<?php echo $totalExpenses; ?> total)
                    <?php endif; ?>
                </h3>
            </div>
            <div class="card-body">
                <?php if (!empty($expenses)): ?>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Category</th>
                                    <th>Description</th>
                                    <th>Amount</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($expenses as $expense): ?>
                                    <tr>
                                        <td><?php echo date('M j, Y', strtotime($expense['expense_date'])); ?></td>
                                        <td>
                                            <span class="category-badge">
                                                <?php echo htmlspecialchars($expense['category_name']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php echo htmlspecialchars($expense['description'] ?: 'No description'); ?>
                                        </td>
                                        <td class="amount">
                                            $<?php echo number_format($expense['amount'], 2); ?>
                                        </td>
                                        <td class="actions">
                                            <a href="edit-expense.php?id=<?php echo $expense['id']; ?>" 
                                               class="btn btn-sm btn-secondary">Edit</a>
                                            <a href="?delete=<?php echo $expense['id']; ?>" 
                                               class="btn btn-sm btn-danger"
                                               onclick="return confirm('Are you sure you want to delete this expense?')">Delete</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <?php if ($totalPages > 1): ?>
                        <div class="pagination">
                            <?php
                            $queryParams = $_GET;
                            unset($queryParams['page']);
                            $baseUrl = 'expenses.php?' . http_build_query($queryParams);
                            $baseUrl = $baseUrl ? $baseUrl . '&' : 'expenses.php?';
                            ?>
                            
                            <?php if ($page > 1): ?>
                                <a href="<?php echo $baseUrl; ?>page=<?php echo $page - 1; ?>" class="btn btn-sm btn-secondary">Previous</a>
                            <?php endif; ?>
                            
                            <span class="pagination-info">
                                Page <?php echo $page; ?> of <?php echo $totalPages; ?>
                            </span>
                            
                            <?php if ($page < $totalPages): ?>
                                <a href="<?php echo $baseUrl; ?>page=<?php echo $page + 1; ?>" class="btn btn-sm btn-secondary">Next</a>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                <?php else: ?>
                    <div class="empty-state">
                        <p>No expenses found matching your criteria.</p>
                        <a href="add-expense.php" class="btn btn-primary">Add Your First Expense</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="../assets/js/main.js"></script>
</body>
</html>

