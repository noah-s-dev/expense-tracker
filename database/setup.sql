-- Personal Expense Tracker Database Setup
-- This script creates the database and tables needed for the expense tracking application

-- Create database
CREATE DATABASE IF NOT EXISTS expense_tracker;
USE expense_tracker;

-- Create users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Create expense categories table
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create expenses table
CREATE TABLE IF NOT EXISTS expenses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    category_id INT NOT NULL,
    amount DECIMAL(10, 2) NOT NULL,
    description TEXT,
    expense_date DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT,
    INDEX idx_user_date (user_id, expense_date),
    INDEX idx_category (category_id),
    INDEX idx_date (expense_date)
);

-- Insert default categories
INSERT INTO categories (name, description) VALUES
('Food & Dining', 'Restaurants, groceries, and food-related expenses'),
('Transportation', 'Gas, public transport, taxi, and vehicle maintenance'),
('Shopping', 'Clothing, electronics, and general shopping'),
('Entertainment', 'Movies, games, hobbies, and recreational activities'),
('Bills & Utilities', 'Electricity, water, internet, phone bills'),
('Healthcare', 'Medical expenses, pharmacy, and health insurance'),
('Education', 'Books, courses, and educational materials'),
('Travel', 'Hotels, flights, and vacation expenses'),
('Home & Garden', 'Home improvement, furniture, and gardening'),
('Other', 'Miscellaneous expenses that don\'t fit other categories');

-- Create a view for expense summary
CREATE VIEW expense_summary AS
SELECT 
    e.user_id,
    c.name as category_name,
    DATE_FORMAT(e.expense_date, '%Y-%m') as month_year,
    COUNT(*) as transaction_count,
    SUM(e.amount) as total_amount
FROM expenses e
JOIN categories c ON e.category_id = c.id
GROUP BY e.user_id, c.id, DATE_FORMAT(e.expense_date, '%Y-%m');

-- Create a view for daily expense totals
CREATE VIEW daily_expenses AS
SELECT 
    e.user_id,
    e.expense_date,
    COUNT(*) as transaction_count,
    SUM(e.amount) as daily_total
FROM expenses e
GROUP BY e.user_id, e.expense_date
ORDER BY e.expense_date DESC;

