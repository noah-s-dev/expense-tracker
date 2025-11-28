<?php
/**
 * 404 Error Page
 * Personal Expense Tracker Application
 */

require_once '../includes/config.php';

http_response_code(404);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page Not Found - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container">
        <div class="empty-state" style="padding: 4rem 1rem; text-align: center;">
            <h1 style="font-size: 6rem; color: #007bff; margin-bottom: 1rem;">404</h1>
            <h2 style="margin-bottom: 1rem;">Page Not Found</h2>
            <p style="font-size: 1.1rem; margin-bottom: 2rem; color: #6c757d;">
                The page you're looking for doesn't exist or has been moved.
            </p>
            <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                <a href="../index.php" class="btn btn-primary">Go Home</a>
                <?php if (isLoggedIn()): ?>
                    <a href="dashboard.php" class="btn btn-secondary">Dashboard</a>
                    <a href="expenses.php" class="btn btn-secondary">View Expenses</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-secondary">Login</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>

