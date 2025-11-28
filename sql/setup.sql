-- Personal Expense Tracker Database Setup (Fixed Version)
-- This file creates the necessary database structure for the expense tracking application
--
-- EXECUTION ORDER:
-- 1. Run this file FIRST to create database structure and demo user
-- 2. Then run sample_data.sql to populate with additional test data
--
-- ========================================

-- Create database
CREATE DATABASE IF NOT EXISTS expense_tracker;
USE expense_tracker;

-- Drop existing tables if they exist (to avoid conflicts)
DROP TABLE IF EXISTS expenses;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS users;

-- Users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Categories table
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    color VARCHAR(7) DEFAULT '#007bff', -- Hex color code
    is_default BOOLEAN DEFAULT FALSE, -- For predefined categories
    user_id INT NULL, -- NULL for default categories, user_id for custom categories
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_category_per_user (name, user_id)
);

-- Expenses table
CREATE TABLE expenses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    category_id INT NOT NULL,
    amount DECIMAL(10, 2) NOT NULL,
    description VARCHAR(255),
    notes TEXT,
    expense_date DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT,
    INDEX idx_user_date (user_id, expense_date),
    INDEX idx_category (category_id),
    INDEX idx_expense_date (expense_date)
);

-- Create indexes for better performance
CREATE INDEX idx_users_username ON users(username);
CREATE INDEX idx_users_email ON users(email);
CREATE INDEX idx_categories_user ON categories(user_id);
CREATE INDEX idx_expenses_user_category ON expenses(user_id, category_id);

-- Insert default categories
INSERT INTO categories (name, description, color, is_default) VALUES
('Food & Dining', 'Restaurants, groceries, and food-related expenses', '#28a745', TRUE),
('Transportation', 'Gas, public transport, car maintenance, and travel', '#17a2b8', TRUE),
('Shopping', 'Clothing, electronics, and general purchases', '#ffc107', TRUE),
('Entertainment', 'Movies, games, hobbies, and recreational activities', '#e83e8c', TRUE),
('Bills & Utilities', 'Rent, electricity, water, internet, and phone bills', '#6f42c1', TRUE),
('Healthcare', 'Medical expenses, pharmacy, and health insurance', '#fd7e14', TRUE),
('Education', 'Books, courses, tuition, and educational materials', '#20c997', TRUE),
('Personal Care', 'Haircuts, cosmetics, and personal hygiene', '#6c757d', TRUE),
('Home & Garden', 'Home improvement, furniture, and gardening', '#795548', TRUE),
('Miscellaneous', 'Other expenses that don\'t fit specific categories', '#343a40', TRUE);

-- Create demo user for testing (password: demo123)
INSERT INTO users (username, email, password_hash, first_name, last_name) VALUES
('demo_user', 'demo@expensetracker.com', '$2y$10$e9kBf1eaaCY2bnwXqKlSFesEvx7VlOYkk2BBfbGoSAfQx2.jGa/Oy', 'Demo', 'User');

-- Create a view for expense summary
CREATE OR REPLACE VIEW expense_summary AS
SELECT 
    e.id,
    e.user_id,
    e.amount,
    e.description,
    e.notes,
    e.expense_date,
    e.created_at,
    c.name as category_name,
    c.color as category_color,
    YEAR(e.expense_date) as expense_year,
    MONTH(e.expense_date) as expense_month
FROM expenses e
JOIN categories c ON e.category_id = c.id;
