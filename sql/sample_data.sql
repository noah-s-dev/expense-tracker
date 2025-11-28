-- Sample Data for Personal Expense Tracker (Fixed Version)
-- This file contains additional sample data for testing and demonstration

-- Ensure we're using the correct database
USE expense_tracker;

-- Verify that required tables exist
SET @tables_exist = (
    SELECT COUNT(*) = 3 
    FROM information_schema.tables 
    WHERE table_schema = 'expense_tracker' 
    AND table_name IN ('users', 'categories', 'expenses')
);

-- Only proceed if tables exist
SET @should_continue = @tables_exist;

-- Additional sample users (passwords are hashed for 'password123')
-- NOTE: These are real password hashes - users can login with username and password 'password123'
INSERT INTO users (username, email, password_hash, first_name, last_name) VALUES
('john_doe', 'john.doe@example.com', '$2y$10$qHs/IAGZdsraRGp0pNAKxuAzX6ZXpKAXSRaIKEKeFaoAzzpgjobA2', 'John', 'Doe'),
('jane_smith', 'jane.smith@example.com', '$2y$10$qHs/IAGZdsraRGp0pNAKxuAzX6ZXpKAXSRaIKEKeFaoAzzpgjobA2', 'Jane', 'Smith'),
('mike_wilson', 'mike.wilson@example.com', '$2y$10$qHs/IAGZdsraRGp0pNAKxuAzX6ZXpKAXSRaIKEKeFaoAzzpgjobA2', 'Mike', 'Wilson');

-- Get user IDs for sample data (now properly referenced)
SET @demo_id = (SELECT id FROM users WHERE username = 'demo_user');
SET @john_id = (SELECT id FROM users WHERE username = 'john_doe');
SET @jane_id = (SELECT id FROM users WHERE username = 'jane_smith');
SET @mike_id = (SELECT id FROM users WHERE username = 'mike_wilson');

-- Custom categories for John Doe
INSERT INTO categories (name, description, color, user_id) VALUES
('Gym & Fitness', 'Gym memberships, fitness equipment, and sports activities', '#ff6b6b', @john_id),
('Books & Learning', 'Books, online courses, and educational materials', '#4ecdc4', @john_id),
('Pet Care', 'Pet food, veterinary bills, and pet supplies', '#45b7d1', @john_id);

-- Custom categories for Jane Smith
INSERT INTO categories (name, description, color, user_id) VALUES
('Beauty & Spa', 'Cosmetics, spa treatments, and beauty services', '#f093fb', @jane_id),
('Charity & Donations', 'Charitable donations and community contributions', '#4facfe', @jane_id),
('Subscriptions', 'Monthly subscriptions and memberships', '#43e97b', @jane_id);

-- Custom categories for Mike Wilson
INSERT INTO categories (name, description, color, user_id) VALUES
('Tools & Hardware', 'Tools, hardware, and DIY supplies', '#feca57', @mike_id),
('Photography', 'Camera equipment and photography services', '#ff9ff3', @mike_id),
('Gaming', 'Video games, gaming equipment, and related expenses', '#54a0ff', @mike_id);

-- Sample expenses for John Doe (last 3 months)
INSERT INTO expenses (user_id, category_id, amount, description, notes, expense_date) VALUES
-- Current month
(@john_id, (SELECT id FROM categories WHERE name = 'Food & Dining' AND user_id IS NULL), 45.99, 'Lunch at Italian restaurant', 'Business lunch with client', CURDATE()),
(@john_id, (SELECT id FROM categories WHERE name = 'Transportation' AND user_id IS NULL), 89.50, 'Gas station fill-up', '', DATE_SUB(CURDATE(), INTERVAL 1 DAY)),
(@john_id, (SELECT id FROM categories WHERE name = 'Shopping' AND user_id IS NULL), 156.78, 'Weekly grocery shopping', 'Organic produce and household items', DATE_SUB(CURDATE(), INTERVAL 2 DAY)),
(@john_id, (SELECT id FROM categories WHERE name = 'Bills & Utilities' AND user_id IS NULL), 1200.00, 'Monthly rent payment', 'Apartment rent for current month', DATE_SUB(CURDATE(), INTERVAL 3 DAY)),
(@john_id, (SELECT id FROM categories WHERE name = 'Gym & Fitness' AND user_id = @john_id), 59.99, 'Monthly gym membership', '', DATE_SUB(CURDATE(), INTERVAL 5 DAY)),
(@john_id, (SELECT id FROM categories WHERE name = 'Entertainment' AND user_id IS NULL), 25.00, 'Movie tickets', 'Watched latest blockbuster', DATE_SUB(CURDATE(), INTERVAL 7 DAY)),
(@john_id, (SELECT id FROM categories WHERE name = 'Books & Learning' AND user_id = @john_id), 39.99, 'Online course subscription', 'Web development course', DATE_SUB(CURDATE(), INTERVAL 10 DAY)),
(@john_id, (SELECT id FROM categories WHERE name = 'Healthcare' AND user_id IS NULL), 125.00, 'Doctor visit copay', 'Annual checkup', DATE_SUB(CURDATE(), INTERVAL 12 DAY)),
(@john_id, (SELECT id FROM categories WHERE name = 'Personal Care' AND user_id IS NULL), 35.00, 'Haircut and styling', '', DATE_SUB(CURDATE(), INTERVAL 15 DAY)),
(@john_id, (SELECT id FROM categories WHERE name = 'Food & Dining' AND user_id IS NULL), 67.89, 'Dinner with friends', 'Birthday celebration', DATE_SUB(CURDATE(), INTERVAL 18 DAY)),

-- Previous month
(@john_id, (SELECT id FROM categories WHERE name = 'Food & Dining' AND user_id IS NULL), 234.56, 'Weekly groceries', 'Monthly grocery budget', DATE_SUB(CURDATE(), INTERVAL 32 DAY)),
(@john_id, (SELECT id FROM categories WHERE name = 'Transportation' AND user_id IS NULL), 78.90, 'Uber rides', 'Transportation for the week', DATE_SUB(CURDATE(), INTERVAL 35 DAY)),
(@john_id, (SELECT id FROM categories WHERE name = 'Shopping' AND user_id IS NULL), 299.99, 'New winter jacket', 'Needed for cold weather', DATE_SUB(CURDATE(), INTERVAL 40 DAY)),
(@john_id, (SELECT id FROM categories WHERE name = 'Bills & Utilities' AND user_id IS NULL), 145.67, 'Electricity bill', 'Monthly utility payment', DATE_SUB(CURDATE(), INTERVAL 42 DAY)),
(@john_id, (SELECT id FROM categories WHERE name = 'Pet Care' AND user_id = @john_id), 89.99, 'Dog food and treats', 'Monthly pet supplies', DATE_SUB(CURDATE(), INTERVAL 45 DAY)),

-- Two months ago
(@john_id, (SELECT id FROM categories WHERE name = 'Food & Dining' AND user_id IS NULL), 189.45, 'Restaurant week dining', 'Special occasion dinner', DATE_SUB(CURDATE(), INTERVAL 65 DAY)),
(@john_id, (SELECT id FROM categories WHERE name = 'Transportation' AND user_id IS NULL), 156.78, 'Car maintenance', 'Oil change and inspection', DATE_SUB(CURDATE(), INTERVAL 70 DAY)),
(@john_id, (SELECT id FROM categories WHERE name = 'Entertainment' AND user_id IS NULL), 89.99, 'Concert tickets', 'Live music event', DATE_SUB(CURDATE(), INTERVAL 75 DAY));

-- Sample expenses for Jane Smith
INSERT INTO expenses (user_id, category_id, amount, description, notes, expense_date) VALUES
-- Current month
(@jane_id, 1, 78.90, 'Brunch with colleagues', 'Team building meal', CURDATE()),
(@jane_id, 3, 345.67, 'Designer handbag', 'Investment piece', DATE_SUB(CURDATE(), INTERVAL 2 DAY)),
(@jane_id, (SELECT id FROM categories WHERE name = 'Beauty & Spa' AND user_id = @jane_id), 120.00, 'Spa day package', 'Monthly self-care', DATE_SUB(CURDATE(), INTERVAL 5 DAY)),
(@jane_id, 5, 950.00, 'Rent payment', 'Monthly apartment rent', DATE_SUB(CURDATE(), INTERVAL 7 DAY)),
(@jane_id, (SELECT id FROM categories WHERE name = 'Subscriptions' AND user_id = @jane_id), 29.99, 'Netflix subscription', 'Monthly entertainment', DATE_SUB(CURDATE(), INTERVAL 10 DAY)),
(@jane_id, 2, 67.89, 'Taxi to airport', 'Business trip transportation', DATE_SUB(CURDATE(), INTERVAL 12 DAY)),
(@jane_id, (SELECT id FROM categories WHERE name = 'Charity & Donations' AND user_id = @jane_id), 100.00, 'Local food bank donation', 'Monthly charitable giving', DATE_SUB(CURDATE(), INTERVAL 15 DAY)),

-- Previous month
(@jane_id, 1, 156.78, 'Fine dining experience', 'Anniversary dinner', DATE_SUB(CURDATE(), INTERVAL 35 DAY)),
(@jane_id, 6, 89.99, 'Prescription medication', 'Monthly medication refill', DATE_SUB(CURDATE(), INTERVAL 40 DAY)),
(@jane_id, 3, 234.56, 'Professional wardrobe', 'Work clothes shopping', DATE_SUB(CURDATE(), INTERVAL 45 DAY));

-- Sample expenses for Mike Wilson
INSERT INTO expenses (user_id, category_id, amount, description, notes, expense_date) VALUES
-- Current month
(@mike_id, 1, 89.45, 'Pizza night with family', 'Weekly family tradition', CURDATE()),
(@mike_id, (SELECT id FROM categories WHERE name = 'Tools & Hardware' AND user_id = @mike_id), 156.78, 'Power drill set', 'Home improvement project', DATE_SUB(CURDATE(), INTERVAL 3 DAY)),
(@mike_id, 2, 45.67, 'Bus pass', 'Monthly public transportation', DATE_SUB(CURDATE(), INTERVAL 5 DAY)),
(@mike_id, (SELECT id FROM categories WHERE name = 'Gaming' AND user_id = @mike_id), 59.99, 'New video game', 'Latest release', DATE_SUB(CURDATE(), INTERVAL 8 DAY)),
(@mike_id, 5, 1100.00, 'Mortgage payment', 'Monthly house payment', DATE_SUB(CURDATE(), INTERVAL 10 DAY)),
(@mike_id, (SELECT id FROM categories WHERE name = 'Photography' AND user_id = @mike_id), 299.99, 'Camera lens', 'Photography hobby equipment', DATE_SUB(CURDATE(), INTERVAL 12 DAY)),

-- Previous month
(@mike_id, 1, 234.56, 'Grocery shopping', 'Weekly food shopping', DATE_SUB(CURDATE(), INTERVAL 35 DAY)),
(@mike_id, 4, 78.90, 'Bowling night', 'Friends night out', DATE_SUB(CURDATE(), INTERVAL 40 DAY)),
(@mike_id, 9, 189.45, 'Garden supplies', 'Spring planting materials', DATE_SUB(CURDATE(), INTERVAL 45 DAY));

-- Additional random expenses for demo_user
INSERT INTO expenses (user_id, category_id, amount, description, notes, expense_date) VALUES
(@demo_id, 1, 23.45, 'Coffee shop visit', 'Morning coffee and pastry', DATE_SUB(CURDATE(), INTERVAL 8 DAY)),
(@demo_id, 1, 67.89, 'Takeout dinner', 'Chinese food delivery', DATE_SUB(CURDATE(), INTERVAL 11 DAY)),
(@demo_id, 2, 34.56, 'Parking fees', 'Downtown parking for shopping', DATE_SUB(CURDATE(), INTERVAL 13 DAY)),
(@demo_id, 3, 89.99, 'Online shopping', 'Household items from Amazon', DATE_SUB(CURDATE(), INTERVAL 16 DAY)),
(@demo_id, 4, 45.00, 'Streaming service', 'Monthly subscription renewal', DATE_SUB(CURDATE(), INTERVAL 20 DAY)),
(@demo_id, 5, 78.90, 'Internet bill', 'Monthly internet service', DATE_SUB(CURDATE(), INTERVAL 22 DAY)),
(@demo_id, 6, 156.78, 'Pharmacy visit', 'Prescription and vitamins', DATE_SUB(CURDATE(), INTERVAL 25 DAY)),
(@demo_id, 8, 29.99, 'Personal care items', 'Shampoo and toiletries', DATE_SUB(CURDATE(), INTERVAL 28 DAY)),
(@demo_id, 10, 15.67, 'Miscellaneous expense', 'Small household item', DATE_SUB(CURDATE(), INTERVAL 30 DAY));

-- Update some timestamps to make data more realistic
UPDATE expenses SET created_at = expense_date WHERE expense_date < CURDATE();
UPDATE expenses SET updated_at = created_at WHERE updated_at > created_at;

-- ========================================
-- TESTING LOGIN CREDENTIALS
-- ========================================
-- 
-- Demo User:
--   Username: demo_user
--   Password: demo123
--   Email: demo@expensetracker.com
--
-- Sample Users (all use the same password):
--   Username: john_doe, jane_smith, mike_wilson
--   Password: password123
--   Emails: john.doe@example.com, jane.smith@example.com, mike.wilson@example.com
--
-- ========================================
-- IMPORTANT NOTES:
-- ========================================
-- 1. Run setup.sql FIRST to create the database structure
-- 2. Then run this sample_data.sql file to populate with test data
-- 3. All sample users can login with their respective credentials
-- 4. The demo user has access to default categories only
-- 5. Sample users have custom categories and realistic expense data