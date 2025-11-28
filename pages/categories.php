<?php
/**
 * Categories Management Page
 */

require_once '../config/database.php';
require_once '../includes/Database.php';
require_once '../includes/functions.php';
require_once '../includes/session.php';

// Require login
require_login();

$user_id = get_current_user_id();
$db = new Database();

try {
    // Get user's custom categories
    $user_categories = $db->fetchAll(
        "SELECT c.*, COUNT(e.id) as expense_count 
         FROM categories c 
         LEFT JOIN expenses e ON c.id = e.category_id AND e.user_id = ?
         WHERE c.user_id = ? 
         GROUP BY c.id 
         ORDER BY c.name",
        [$user_id, $user_id]
    );
    
    // Get default categories with usage count
    $default_categories = $db->fetchAll(
        "SELECT c.*, COUNT(e.id) as expense_count 
         FROM categories c 
         LEFT JOIN expenses e ON c.id = e.category_id AND e.user_id = ?
         WHERE c.is_default = 1 
         GROUP BY c.id 
         ORDER BY c.name",
        [$user_id]
    );
    
} catch (Exception $e) {
    log_error("Categories page error: " . $e->getMessage());
    $user_categories = [];
    $default_categories = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories - <?php echo APP_NAME; ?></title>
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
        <?php display_flash_message(); ?>
        
        <!-- Header -->
        <div class="row mb-4">
            <div class="col">
                <div class="d-flex justify-content-between align-items-center">
                    <h2><i class="bi bi-tags"></i> Expense Categories</h2>
                    <a href="add_category.php" class="btn btn-primary">
                        <i class="bi bi-plus"></i> Add Category
                    </a>
                </div>
            </div>
        </div>
        
        <div class="row">
            <!-- User Categories -->
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="bi bi-person-check"></i> My Categories
                            <span class="badge bg-primary ms-2"><?php echo count($user_categories); ?></span>
                        </h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($user_categories)): ?>
                            <div class="text-center py-4">
                                <i class="bi bi-tags fs-1 text-muted"></i>
                                <h6 class="mt-3">No custom categories yet</h6>
                                <p class="text-muted">Create your own categories to better organize your expenses.</p>
                                <a href="add_category.php" class="btn btn-primary btn-sm">Add Category</a>
                            </div>
                        <?php else: ?>
                            <div class="list-group list-group-flush">
                                <?php foreach ($user_categories as $category): ?>
                                    <div class="list-group-item d-flex justify-content-between align-items-center">
                                        <div class="d-flex align-items-center">
                                            <span class="badge me-3" style="background-color: <?php echo escape_html($category['color']); ?>; width: 20px; height: 20px;"></span>
                                            <div>
                                                <h6 class="mb-1"><?php echo escape_html($category['name']); ?></h6>
                                                <?php if (!empty($category['description'])): ?>
                                                    <small class="text-muted"><?php echo escape_html($category['description']); ?></small>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <span class="badge bg-secondary me-2"><?php echo $category['expense_count']; ?> expenses</span>
                                            <div class="btn-group btn-group-sm" role="group">
                                                <a href="edit_category.php?id=<?php echo $category['id']; ?>" 
                                                   class="btn btn-outline-primary" title="Edit">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <?php if ($category['expense_count'] == 0): ?>
                                                    <a href="delete_category.php?id=<?php echo $category['id']; ?>" 
                                                       class="btn btn-outline-danger" title="Delete"
                                                       onclick="return confirm('Are you sure you want to delete this category?')">
                                                        <i class="bi bi-trash"></i>
                                                    </a>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Default Categories -->
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="bi bi-gear"></i> Default Categories
                            <span class="badge bg-secondary ms-2"><?php echo count($default_categories); ?></span>
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="list-group list-group-flush">
                            <?php foreach ($default_categories as $category): ?>
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    <div class="d-flex align-items-center">
                                        <span class="badge me-3" style="background-color: <?php echo escape_html($category['color']); ?>; width: 20px; height: 20px;"></span>
                                        <div>
                                            <h6 class="mb-1"><?php echo escape_html($category['name']); ?></h6>
                                            <?php if (!empty($category['description'])): ?>
                                                <small class="text-muted"><?php echo escape_html($category['description']); ?></small>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div>
                                        <span class="badge bg-info"><?php echo $category['expense_count']; ?> expenses</span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <div class="mt-3">
                            <small class="text-muted">
                                <i class="bi bi-info-circle"></i> 
                                Default categories are provided by the system and cannot be modified.
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Category Statistics -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="bi bi-bar-chart"></i> Category Usage Statistics
                        </h5>
                    </div>
                    <div class="card-body">
                        <?php
                        $all_categories = array_merge($user_categories, $default_categories);
                        $total_expenses = array_sum(array_column($all_categories, 'expense_count'));
                        
                        if ($total_expenses > 0):
                            // Sort by expense count
                            usort($all_categories, function($a, $b) {
                                return $b['expense_count'] - $a['expense_count'];
                            });
                        ?>
                            <div class="row">
                                <?php foreach (array_slice($all_categories, 0, 6) as $category): ?>
                                    <?php if ($category['expense_count'] > 0): ?>
                                        <?php $percentage = calculate_percentage($category['expense_count'], $total_expenses); ?>
                                        <div class="col-md-4 mb-3">
                                            <div class="d-flex justify-content-between align-items-center mb-1">
                                                <span class="small d-flex align-items-center">
                                                    <span class="badge me-2" style="background-color: <?php echo escape_html($category['color']); ?>; width: 12px; height: 12px;"></span>
                                                    <?php echo escape_html($category['name']); ?>
                                                </span>
                                                <span class="small text-muted"><?php echo $category['expense_count']; ?></span>
                                            </div>
                                            <div class="progress" style="height: 6px;">
                                                <div class="progress-bar" role="progressbar" 
                                                     style="width: <?php echo $percentage; ?>%; background-color: <?php echo escape_html($category['color']); ?>"
                                                     aria-valuenow="<?php echo $percentage; ?>" aria-valuemin="0" aria-valuemax="100">
                                                </div>
                                            </div>
                                            <small class="text-muted"><?php echo $percentage; ?>%</small>
                                        </div>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-4">
                                <i class="bi bi-bar-chart fs-1 text-muted"></i>
                                <h6 class="mt-3">No expense data yet</h6>
                                <p class="text-muted">Start adding expenses to see category usage statistics.</p>
                                <a href="add_expense.php" class="btn btn-primary btn-sm">Add Expense</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

