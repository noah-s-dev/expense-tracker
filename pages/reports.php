<?php
/**
 * Reports Page
 * Personal Expense Tracker Application
 */

require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/expenses.php';

/**
 * Get total expenses using daily_expenses view
 */
function getTotalExpensesFromView($userId, $dateFrom = null, $dateTo = null) {
    $db = getDBConnection();
    if (!$db) {
        return ['total' => 0, 'count' => 0];
    }
    
    try {
        $sql = "SELECT SUM(transaction_count) as total_count, 
                       SUM(daily_total) as total_amount
                FROM daily_expenses 
                WHERE user_id = ?";
        
        $params = [$userId];
        
        if ($dateFrom && $dateTo) {
            $sql .= " AND expense_date BETWEEN ? AND ?";
            $params[] = $dateFrom;
            $params[] = $dateTo;
        }
        
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        
        $result = $stmt->fetch();
        
        return [
            'total' => (float)($result['total_amount'] ?? 0),
            'count' => (int)($result['total_count'] ?? 0)
        ];
        
    } catch (PDOException $e) {
        error_log("Get total expenses from view error: " . $e->getMessage());
        return ['total' => 0, 'count' => 0];
    }
}

/**
 * Get category summary using expense_summary view
 */
function getCategorySummaryFromView($userId, $dateFrom = null, $dateTo = null) {
    $db = getDBConnection();
    if (!$db) {
        return [];
    }
    
    try {
        $sql = "SELECT category_name,
                       SUM(transaction_count) as transaction_count,
                       SUM(total_amount) as total_amount,
                       AVG(total_amount / transaction_count) as average_amount
                FROM expense_summary 
                WHERE user_id = ?";
        
        $params = [$userId];
        
        if ($dateFrom && $dateTo) {
            // Convert dates to month-year format for filtering
            $fromMonth = date('Y-m', strtotime($dateFrom));
            $toMonth = date('Y-m', strtotime($dateTo));
            $sql .= " AND month_year BETWEEN ? AND ?";
            $params[] = $fromMonth;
            $params[] = $toMonth;
        }
        
        $sql .= " GROUP BY category_name
                  ORDER BY total_amount DESC";
        
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        
        return $stmt->fetchAll();
        
    } catch (PDOException $e) {
        error_log("Get category summary from view error: " . $e->getMessage());
        return [];
    }
}

/**
 * Get daily summary using daily_expenses view
 */
function getDailySummaryFromView($userId, $dateFrom = null, $dateTo = null) {
    $db = getDBConnection();
    if (!$db) {
        return [];
    }
    
    try {
        $sql = "SELECT expense_date, transaction_count, daily_total
                FROM daily_expenses 
                WHERE user_id = ?";
        
        $params = [$userId];
        
        if ($dateFrom && $dateTo) {
            $sql .= " AND expense_date BETWEEN ? AND ?";
            $params[] = $dateFrom;
            $params[] = $dateTo;
        }
        
        $sql .= " ORDER BY expense_date DESC";
        
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        
        return $stmt->fetchAll();
        
    } catch (PDOException $e) {
        error_log("Get daily summary from view error: " . $e->getMessage());
        return [];
    }
}

// Require login
requireLogin();

$user = getCurrentUser();

// Get date range from form or default to current month
$dateFrom = $_GET['date_from'] ?? date('Y-m-01');
$dateTo = $_GET['date_to'] ?? date('Y-m-t');

// Get summary data using database views
$totalExpenses = getTotalExpensesFromView($user['id'], $dateFrom, $dateTo);
$categorySummary = getCategorySummaryFromView($user['id'], $dateFrom, $dateTo);
$dailySummary = getDailySummaryFromView($user['id'], $dateFrom, $dateTo);

// Calculate period comparison (previous period)
$periodDays = (strtotime($dateTo) - strtotime($dateFrom)) / (60 * 60 * 24) + 1;
$prevDateTo = date('Y-m-d', strtotime($dateFrom . ' -1 day'));
$prevDateFrom = date('Y-m-d', strtotime($prevDateTo . ' -' . ($periodDays - 1) . ' days'));
$prevTotalExpenses = getTotalExpensesFromView($user['id'], $prevDateFrom, $prevDateTo);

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
    <title>Reports - <?php echo APP_NAME; ?></title>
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
                <a href="add-expense.php" class="nav-link">Add + </a>
                <a href="reports.php" class="nav-link active">Reports</a>
                <div class="nav-user">
                    <span>Welcome, <?php echo htmlspecialchars($user['username']); ?></span>
                    <a href="?logout=1" class="nav-link">Logout</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="page-header">
            <h1>Expense Reports</h1>
            <p>Analyze your spending patterns</p>
        </div>

        <!-- Date Range Filter -->
        <div class="card">
            <div class="card-header">
                <h3>Select Date Range</h3>
            </div>
            <div class="card-body">
                <form method="GET" class="filter-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="date_from">From Date</label>
                            <input 
                                type="date" 
                                id="date_from" 
                                name="date_from" 
                                value="<?php echo htmlspecialchars($dateFrom); ?>"
                                required
                            >
                        </div>
                        
                        <div class="form-group">
                            <label for="date_to">To Date</label>
                            <input 
                                type="date" 
                                id="date_to" 
                                name="date_to" 
                                value="<?php echo htmlspecialchars($dateTo); ?>"
                                required
                            >
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Update Report</button>
                        <button type="button" class="btn btn-secondary" onclick="setCurrentMonth()">Current Month</button>
                        <button type="button" class="btn btn-secondary" onclick="setLastMonth()">Last Month</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Summary Cards -->
        <div class="summary-cards">
            <div class="card">
                <div class="card-header">
                    <h3>Total Expenses</h3>
                </div>
                <div class="card-body">
                    <div class="stat-value">$<?php echo number_format($totalExpenses['total'], 2); ?></div>
                    <div class="stat-label"><?php echo $totalExpenses['count']; ?> transactions</div>
                    <?php if ($prevTotalExpenses['total'] > 0): ?>
                        <?php 
                        $change = $totalExpenses['total'] - $prevTotalExpenses['total'];
                        $changePercent = ($change / $prevTotalExpenses['total']) * 100;
                        $changeClass = $change >= 0 ? 'increase' : 'decrease';
                        ?>
                        <div class="stat-change <?php echo $changeClass; ?>">
                            <?php echo $change >= 0 ? '+' : ''; ?>$<?php echo number_format(abs($change), 2); ?>
                            (<?php echo number_format(abs($changePercent), 1); ?>%)
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <h3>Daily Average</h3>
                </div>
                <div class="card-body">
                    <div class="stat-value">
                        $<?php echo number_format($totalExpenses['total'] / max(1, $periodDays), 2); ?>
                    </div>
                    <div class="stat-label">Over <?php echo $periodDays; ?> days</div>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <h3>Largest Expense</h3>
                </div>
                <div class="card-body">
                    <?php 
                    $expenses = getExpenses($user['id'], ['date_from' => $dateFrom, 'date_to' => $dateTo, 'limit' => 1]);
                    if (!empty($expenses)) {
                        // Find the largest expense
                        $allExpenses = getExpenses($user['id'], ['date_from' => $dateFrom, 'date_to' => $dateTo]);
                        $largestExpense = null;
                        $maxAmount = 0;
                        foreach ($allExpenses as $expense) {
                            if ($expense['amount'] > $maxAmount) {
                                $maxAmount = $expense['amount'];
                                $largestExpense = $expense;
                            }
                        }
                        
                        if ($largestExpense) {
                            echo '<div class="stat-value">$' . number_format($largestExpense['amount'], 2) . '</div>';
                            echo '<div class="stat-label">' . htmlspecialchars($largestExpense['category_name']) . '</div>';
                        }
                    } else {
                        echo '<div class="stat-value">$0.00</div>';
                        echo '<div class="stat-label">No expenses</div>';
                    }
                    ?>
                </div>
            </div>
        </div>

        <!-- Category Breakdown -->
        <?php if (!empty($categorySummary)): ?>
        <div class="card">
            <div class="card-header">
                <h3>Expenses by Category</h3>
            </div>
            <div class="card-body">
                <div class="category-breakdown">
                    <?php foreach ($categorySummary as $category): ?>
                        <?php if ($category['total_amount'] > 0): ?>
                            <div class="category-item">
                                <div class="category-info">
                                    <div class="category-name"><?php echo htmlspecialchars($category['category_name']); ?></div>
                                    <div class="category-stats">
                                        <?php echo $category['transaction_count']; ?> transactions | 
                                        Avg: $<?php echo number_format($category['average_amount'], 2); ?>
                                    </div>
                                </div>
                                <div class="category-amount">
                                    $<?php echo number_format($category['total_amount'], 2); ?>
                                    <div class="category-percentage">
                                        <?php echo number_format(($category['total_amount'] / $totalExpenses['total']) * 100, 1); ?>%
                                    </div>
                                </div>
                                <div class="category-bar">
                                    <div class="category-bar-fill" style="width: <?php echo ($category['total_amount'] / $totalExpenses['total']) * 100; ?>%"></div>
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Daily Breakdown -->
        <?php if (!empty($dailySummary)): ?>
        <div class="card">
            <div class="card-header">
                <h3>Daily Expenses</h3>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Transactions</th>
                                <th>Total Amount</th>
                                <th>% of Period</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($dailySummary as $day): ?>
                                <tr>
                                    <td><?php echo date('M j, Y', strtotime($day['expense_date'])); ?></td>
                                    <td><?php echo $day['transaction_count']; ?></td>
                                    <td>$<?php echo number_format($day['daily_total'], 2); ?></td>
                                    <td><?php echo number_format(($day['daily_total'] / $totalExpenses['total']) * 100, 1); ?>%</td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <?php if (empty($categorySummary) && empty($dailySummary)): ?>
        <div class="card">
            <div class="card-body">
                <div class="empty-state">
                    <p>No expenses found for the selected date range.</p>
                    <a href="add-expense.php" class="btn btn-primary">Add Your First Expense</a>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <script src="../assets/js/main.js"></script>
    <script>
        function setCurrentMonth() {
            const now = new Date();
            const firstDay = new Date(now.getFullYear(), now.getMonth(), 1);
            const lastDay = new Date(now.getFullYear(), now.getMonth() + 1, 0);
            
            document.getElementById('date_from').value = firstDay.toISOString().split('T')[0];
            document.getElementById('date_to').value = lastDay.toISOString().split('T')[0];
        }
        
        function setLastMonth() {
            const now = new Date();
            const firstDay = new Date(now.getFullYear(), now.getMonth() - 1, 1);
            const lastDay = new Date(now.getFullYear(), now.getMonth(), 0);
            
            document.getElementById('date_from').value = firstDay.toISOString().split('T')[0];
            document.getElementById('date_to').value = lastDay.toISOString().split('T')[0];
        }
    </script>
</body>
</html>

