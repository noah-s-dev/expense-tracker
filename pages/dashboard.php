<?php
/**
 * Dashboard Page
 * Personal Expense Tracker Application
 */

require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/expenses.php';

// Require login
requireLogin();

$user = getCurrentUser();
$categories = getCategories();

// Get recent expenses (last 10)
$recentExpenses = getExpenses($user['id'], ['limit' => 10]);

// Get current month totals
$currentMonth = date('Y-m-01');
$nextMonth = date('Y-m-01', strtotime('+1 month'));
$monthlyTotal = getTotalExpenses($user['id'], $currentMonth, $nextMonth);

// Get category summary for current month
$categorySummary = getExpenseSummaryByCategory($user['id'], $currentMonth, $nextMonth);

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
    <title>Dashboard - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-brand">
                <h2><?php echo APP_NAME; ?></h2>
            </div>
            <div class="nav-menu">
                <a href="dashboard.php" class="nav-link active">Dashboard</a>
                <a href="expenses.php" class="nav-link">Expenses</a>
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
        <div class="dashboard-header">
            <h1>Dashboard</h1>
            <p>Overview of your expenses</p>
        </div>

        <!-- Summary Cards -->
        <div class="summary-cards">
            <div class="card">
                <div class="card-header">
                    <h3>This Month</h3>
                </div>
                <div class="card-body">
                    <div class="stat-value">$<?php echo number_format($monthlyTotal['total'], 2); ?></div>
                    <div class="stat-label"><?php echo $monthlyTotal['count']; ?> transactions</div>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <h3>Average per Day</h3>
                </div>
                <div class="card-body">
                    <div class="stat-value">
                        $<?php 
                        $daysInMonth = date('j');
                        $avgPerDay = $daysInMonth > 0 ? $monthlyTotal['total'] / $daysInMonth : 0;
                        echo number_format($avgPerDay, 2); 
                        ?>
                    </div>
                    <div class="stat-label">Based on <?php echo $daysInMonth; ?> days</div>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <h3>Top Category</h3>
                </div>
                <div class="card-body">
                    <?php if (!empty($categorySummary)): ?>
                        <div class="stat-value">$<?php echo number_format($categorySummary[0]['total_amount'], 2); ?></div>
                        <div class="stat-label"><?php echo htmlspecialchars($categorySummary[0]['category_name']); ?></div>
                    <?php else: ?>
                        <div class="stat-value">$0.00</div>
                        <div class="stat-label">No expenses yet</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="quick-actions">
            <a href="add-expense.php" class="btn btn-primary">Add New Expense</a>
            <a href="expenses.php" class="btn btn-secondary">View All Expenses</a>
            <a href="reports.php" class="btn btn-secondary">View Reports</a>
        </div>

        <!-- Recent Expenses -->
        <div class="card">
            <div class="card-header">
                <h3>Recent Expenses</h3>
                <a href="expenses.php" class="btn btn-sm btn-secondary">View All</a>
            </div>
            <div class="card-body">
                <?php if (!empty($recentExpenses)): ?>
                    <div class="expense-list">
                        <?php foreach ($recentExpenses as $expense): ?>
                            <div class="expense-item">
                                <div class="expense-info">
                                    <div class="expense-description">
                                        <?php echo htmlspecialchars($expense['description'] ?: 'No description'); ?>
                                    </div>
                                    <div class="expense-meta">
                                        <span class="expense-category"><?php echo htmlspecialchars($expense['category_name']); ?></span>
                                        <span class="expense-date"><?php echo date('M j, Y', strtotime($expense['expense_date'])); ?></span>
                                    </div>
                                </div>
                                <div class="expense-amount">
                                    $<?php echo number_format($expense['amount'], 2); ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <p>No expenses recorded yet.</p>
                        <a href="add-expense.php" class="btn btn-primary">Add Your First Expense</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Category Breakdown -->
        <?php if (!empty($categorySummary)): ?>
        <div class="card">
            <div class="card-header">
                <h3>This Month by Category</h3>
            </div>
            <div class="card-body">
                <div class="category-breakdown">
                    <?php foreach ($categorySummary as $category): ?>
                        <?php if ($category['total_amount'] > 0): ?>
                            <div class="category-item">
                                <div class="category-info">
                                    <div class="category-name"><?php echo htmlspecialchars($category['category_name']); ?></div>
                                    <div class="category-count"><?php echo $category['transaction_count']; ?> transactions</div>
                                </div>
                                <div class="category-amount">
                                    $<?php echo number_format($category['total_amount'], 2); ?>
                                </div>
                                <div class="category-bar">
                                    <div class="category-bar-fill" style="width: <?php echo ($category['total_amount'] / $monthlyTotal['total']) * 100; ?>%"></div>
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <script src="../assets/js/main.js"></script>
</body>
</html>

