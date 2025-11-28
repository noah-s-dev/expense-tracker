<?php
/**
 * Expense Management Functions
 * Personal Expense Tracker Application
 */

require_once 'config.php';

/**
 * Get all categories
 * @return array List of categories
 */
function getCategories() {
    $db = getDBConnection();
    if (!$db) {
        return [];
    }
    
    try {
        $stmt = $db->query("SELECT id, name, description FROM categories ORDER BY name");
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Get categories error: " . $e->getMessage());
        return [];
    }
}

/**
 * Add a new expense
 * @param int $userId User ID
 * @param int $categoryId Category ID
 * @param float $amount Expense amount
 * @param string $description Expense description
 * @param string $expenseDate Expense date (Y-m-d format)
 * @return array Result array with success status and message
 */
function addExpense($userId, $categoryId, $amount, $description, $expenseDate) {
    $db = getDBConnection();
    if (!$db) {
        return ['success' => false, 'message' => 'Database connection failed'];
    }
    
    // Validate input
    if (empty($userId) || empty($categoryId) || empty($amount) || empty($expenseDate)) {
        return ['success' => false, 'message' => 'User ID, category, amount, and date are required'];
    }
    
    if (!is_numeric($amount) || $amount <= 0) {
        return ['success' => false, 'message' => 'Amount must be a positive number'];
    }
    
    if (!DateTime::createFromFormat('Y-m-d', $expenseDate)) {
        return ['success' => false, 'message' => 'Invalid date format'];
    }
    
    $description = sanitizeInput($description);
    
    try {
        $stmt = $db->prepare("INSERT INTO expenses (user_id, category_id, amount, description, expense_date) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$userId, $categoryId, $amount, $description, $expenseDate]);
        
        return ['success' => true, 'message' => 'Expense added successfully', 'expense_id' => $db->lastInsertId()];
        
    } catch (PDOException $e) {
        error_log("Add expense error: " . $e->getMessage());
        return ['success' => false, 'message' => 'Failed to add expense. Please try again.'];
    }
}

/**
 * Get expenses for a user with optional filters
 * @param int $userId User ID
 * @param array $filters Optional filters (category_id, date_from, date_to, limit, offset)
 * @return array List of expenses
 */
function getExpenses($userId, $filters = []) {
    $db = getDBConnection();
    if (!$db) {
        return [];
    }
    
    try {
        $sql = "SELECT e.id, e.amount, e.description, e.expense_date, e.created_at, 
                       c.name as category_name, c.id as category_id
                FROM expenses e 
                JOIN categories c ON e.category_id = c.id 
                WHERE e.user_id = ?";
        
        $params = [$userId];
        
        // Apply filters
        if (!empty($filters['category_id'])) {
            $sql .= " AND e.category_id = ?";
            $params[] = $filters['category_id'];
        }
        
        if (!empty($filters['date_from'])) {
            $sql .= " AND e.expense_date >= ?";
            $params[] = $filters['date_from'];
        }
        
        if (!empty($filters['date_to'])) {
            $sql .= " AND e.expense_date <= ?";
            $params[] = $filters['date_to'];
        }
        
        $sql .= " ORDER BY e.expense_date DESC, e.created_at DESC";
        
        // Apply limit and offset
        if (!empty($filters['limit'])) {
            $sql .= " LIMIT ?";
            $params[] = (int)$filters['limit'];
            
            if (!empty($filters['offset'])) {
                $sql .= " OFFSET ?";
                $params[] = (int)$filters['offset'];
            }
        }
        
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        
        return $stmt->fetchAll();
        
    } catch (PDOException $e) {
        error_log("Get expenses error: " . $e->getMessage());
        return [];
    }
}

/**
 * Get a single expense by ID
 * @param int $expenseId Expense ID
 * @param int $userId User ID (for security)
 * @return array|null Expense data or null if not found
 */
function getExpense($expenseId, $userId) {
    $db = getDBConnection();
    if (!$db) {
        return null;
    }
    
    try {
        $stmt = $db->prepare("SELECT e.id, e.amount, e.description, e.expense_date, 
                                     c.name as category_name, c.id as category_id
                              FROM expenses e 
                              JOIN categories c ON e.category_id = c.id 
                              WHERE e.id = ? AND e.user_id = ?");
        $stmt->execute([$expenseId, $userId]);
        
        return $stmt->fetch();
        
    } catch (PDOException $e) {
        error_log("Get expense error: " . $e->getMessage());
        return null;
    }
}

/**
 * Update an expense
 * @param int $expenseId Expense ID
 * @param int $userId User ID (for security)
 * @param int $categoryId Category ID
 * @param float $amount Expense amount
 * @param string $description Expense description
 * @param string $expenseDate Expense date (Y-m-d format)
 * @return array Result array with success status and message
 */
function updateExpense($expenseId, $userId, $categoryId, $amount, $description, $expenseDate) {
    $db = getDBConnection();
    if (!$db) {
        return ['success' => false, 'message' => 'Database connection failed'];
    }
    
    // Validate input
    if (empty($expenseId) || empty($userId) || empty($categoryId) || empty($amount) || empty($expenseDate)) {
        return ['success' => false, 'message' => 'All fields are required'];
    }
    
    if (!is_numeric($amount) || $amount <= 0) {
        return ['success' => false, 'message' => 'Amount must be a positive number'];
    }
    
    if (!DateTime::createFromFormat('Y-m-d', $expenseDate)) {
        return ['success' => false, 'message' => 'Invalid date format'];
    }
    
    $description = sanitizeInput($description);
    
    try {
        $stmt = $db->prepare("UPDATE expenses SET category_id = ?, amount = ?, description = ?, expense_date = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ? AND user_id = ?");
        $result = $stmt->execute([$categoryId, $amount, $description, $expenseDate, $expenseId, $userId]);
        
        if ($stmt->rowCount() > 0) {
            return ['success' => true, 'message' => 'Expense updated successfully'];
        } else {
            return ['success' => false, 'message' => 'Expense not found or no changes made'];
        }
        
    } catch (PDOException $e) {
        error_log("Update expense error: " . $e->getMessage());
        return ['success' => false, 'message' => 'Failed to update expense. Please try again.'];
    }
}

/**
 * Delete an expense
 * @param int $expenseId Expense ID
 * @param int $userId User ID (for security)
 * @return array Result array with success status and message
 */
function deleteExpense($expenseId, $userId) {
    $db = getDBConnection();
    if (!$db) {
        return ['success' => false, 'message' => 'Database connection failed'];
    }
    
    try {
        $stmt = $db->prepare("DELETE FROM expenses WHERE id = ? AND user_id = ?");
        $stmt->execute([$expenseId, $userId]);
        
        if ($stmt->rowCount() > 0) {
            return ['success' => true, 'message' => 'Expense deleted successfully'];
        } else {
            return ['success' => false, 'message' => 'Expense not found'];
        }
        
    } catch (PDOException $e) {
        error_log("Delete expense error: " . $e->getMessage());
        return ['success' => false, 'message' => 'Failed to delete expense. Please try again.'];
    }
}

/**
 * Get expense summary by category
 * @param int $userId User ID
 * @param string $dateFrom Start date (Y-m-d format)
 * @param string $dateTo End date (Y-m-d format)
 * @return array Summary data by category
 */
function getExpenseSummaryByCategory($userId, $dateFrom = null, $dateTo = null) {
    $db = getDBConnection();
    if (!$db) {
        return [];
    }
    
    try {
        $sql = "SELECT c.name as category_name, c.id as category_id,
                       COUNT(e.id) as transaction_count,
                       SUM(e.amount) as total_amount,
                       AVG(e.amount) as average_amount
                FROM categories c
                LEFT JOIN expenses e ON c.id = e.category_id AND e.user_id = ?";
        
        $params = [$userId];
        
        if ($dateFrom && $dateTo) {
            $sql .= " AND e.expense_date BETWEEN ? AND ?";
            $params[] = $dateFrom;
            $params[] = $dateTo;
        }
        
        $sql .= " GROUP BY c.id, c.name
                  ORDER BY total_amount DESC";
        
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        
        return $stmt->fetchAll();
        
    } catch (PDOException $e) {
        error_log("Get expense summary error: " . $e->getMessage());
        return [];
    }
}

/**
 * Get expense summary by date
 * @param int $userId User ID
 * @param string $dateFrom Start date (Y-m-d format)
 * @param string $dateTo End date (Y-m-d format)
 * @return array Summary data by date
 */
function getExpenseSummaryByDate($userId, $dateFrom = null, $dateTo = null) {
    $db = getDBConnection();
    if (!$db) {
        return [];
    }
    
    try {
        $sql = "SELECT expense_date,
                       COUNT(id) as transaction_count,
                       SUM(amount) as daily_total
                FROM expenses 
                WHERE user_id = ?";
        
        $params = [$userId];
        
        if ($dateFrom && $dateTo) {
            $sql .= " AND expense_date BETWEEN ? AND ?";
            $params[] = $dateFrom;
            $params[] = $dateTo;
        }
        
        $sql .= " GROUP BY expense_date
                  ORDER BY expense_date DESC";
        
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        
        return $stmt->fetchAll();
        
    } catch (PDOException $e) {
        error_log("Get expense summary by date error: " . $e->getMessage());
        return [];
    }
}

/**
 * Get total expenses for a user
 * @param int $userId User ID
 * @param string $dateFrom Start date (Y-m-d format)
 * @param string $dateTo End date (Y-m-d format)
 * @return array Total expense data
 */
function getTotalExpenses($userId, $dateFrom = null, $dateTo = null) {
    $db = getDBConnection();
    if (!$db) {
        return ['total' => 0, 'count' => 0];
    }
    
    try {
        $sql = "SELECT COUNT(id) as total_count, 
                       COALESCE(SUM(amount), 0) as total_amount
                FROM expenses 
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
            'total' => (float)$result['total_amount'],
            'count' => (int)$result['total_count']
        ];
        
    } catch (PDOException $e) {
        error_log("Get total expenses error: " . $e->getMessage());
        return ['total' => 0, 'count' => 0];
    }
}
?>

