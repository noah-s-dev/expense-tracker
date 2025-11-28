<?php
/**
 * Edit Category Page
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
$category_id = intval($_GET['id'] ?? 0);

// Get category data
try {
    $category = $db->fetch(
        "SELECT * FROM categories WHERE id = ? AND user_id = ?",
        [$category_id, $user_id]
    );
    
    if (!$category) {
        redirect_with_message('categories.php', 'Category not found.', 'error');
    }
} catch (Exception $e) {
    log_error("Error fetching category: " . $e->getMessage());
    redirect_with_message('categories.php', 'Error loading category.', 'error');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verify CSRF token
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid request. Please try again.';
    } else {
        // Sanitize input
        $name = sanitize_input($_POST['name'] ?? '');
        $description = sanitize_input($_POST['description'] ?? '');
        $color = sanitize_input($_POST['color'] ?? '');
        
        // Validate required fields
        $required_fields = ['name'];
        $field_errors = validate_required_fields($required_fields, $_POST);
        $errors = array_merge($errors, $field_errors);
        
        // Additional validation
        if (empty($errors)) {
            // Validate name length
            if (strlen($name) < 2 || strlen($name) > 100) {
                $errors[] = 'Category name must be between 2 and 100 characters';
            }
            
            // Validate color format
            if (!empty($color) && !preg_match('/^#[0-9A-Fa-f]{6}$/', $color)) {
                $errors[] = 'Please select a valid color';
            }
            
            // Check if category name already exists for this user (excluding current category)
            if (!empty($name)) {
                try {
                    $existing_category = $db->fetch(
                        "SELECT id FROM categories WHERE name = ? AND (user_id = ? OR is_default = 1) AND id != ?",
                        [$name, $user_id, $category_id]
                    );
                    
                    if ($existing_category) {
                        $errors[] = 'A category with this name already exists';
                    }
                } catch (Exception $e) {
                    $errors[] = 'Error checking category name';
                    log_error("Category name check error: " . $e->getMessage());
                }
            }
        }
        
        // Update category if no errors
        if (empty($errors)) {
            try {
                $updated = $db->update(
                    "UPDATE categories SET name = ?, description = ?, color = ? WHERE id = ? AND user_id = ?",
                    [$name, $description, $color, $category_id, $user_id]
                );
                
                if ($updated) {
                    redirect_with_message('categories.php', 'Category updated successfully!');
                } else {
                    $errors[] = 'Failed to update category. Please try again.';
                }
            } catch (Exception $e) {
                $errors[] = 'Failed to update category. Please try again.';
                log_error("Update category error: " . $e->getMessage());
            }
        }
    }
} else {
    // Pre-fill form with existing data
    $name = $category['name'];
    $description = $category['description'];
    $color = $category['color'];
}

$csrf_token = generate_csrf_token();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Category - <?php echo APP_NAME; ?></title>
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
                <div class="card">
                    <div class="card-header">
                        <h4 class="mb-0">
                            <i class="bi bi-pencil-square"></i> Edit Category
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
                            
                            <div class="mb-3">
                                <label for="name" class="form-label">Category Name *</label>
                                <input type="text" class="form-control" id="name" name="name" 
                                       value="<?php echo escape_html($name); ?>" 
                                       placeholder="e.g., Travel, Hobbies, Insurance" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="description" class="form-label">Description (Optional)</label>
                                <textarea class="form-control" id="description" name="description" rows="3" 
                                          placeholder="Brief description of what expenses belong to this category"><?php echo escape_html($description); ?></textarea>
                            </div>
                            
                            <div class="mb-4">
                                <label for="color" class="form-label">Color</label>
                                <div class="row">
                                    <div class="col-md-6">
                                        <input type="color" class="form-control form-control-color" id="color" name="color" 
                                               value="<?php echo escape_html($color); ?>" title="Choose category color">
                                    </div>
                                    <div class="col-md-6">
                                        <div class="d-flex align-items-center h-100">
                                            <small class="text-muted">Choose a color to help identify this category</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Color Presets -->
                            <div class="mb-4">
                                <label class="form-label">Quick Color Selection</label>
                                <div class="d-flex flex-wrap gap-2">
                                    <?php
                                    $preset_colors = [
                                        '#007bff', '#28a745', '#dc3545', '#ffc107', '#17a2b8',
                                        '#6f42c1', '#e83e8c', '#fd7e14', '#20c997', '#6c757d',
                                        '#343a40', '#795548', '#ff5722', '#9c27b0', '#3f51b5'
                                    ];
                                    foreach ($preset_colors as $preset_color):
                                    ?>
                                        <button type="button" class="btn p-0 border" 
                                                style="width: 30px; height: 30px; background-color: <?php echo $preset_color; ?>"
                                                onclick="document.getElementById('color').value = '<?php echo $preset_color; ?>'">
                                        </button>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="categories.php" class="btn btn-secondary">Cancel</a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-check-lg"></i> Update Category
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

