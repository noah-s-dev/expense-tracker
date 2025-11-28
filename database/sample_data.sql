-- Sample data for testing the expense tracker application
-- Run this after setup.sql to populate the database with test data
--
-- Sample Login Credentials:
-- Username: john_doe     | Email: john@example.com    | Password: password123
-- Username: jane_smith   | Email: jane@example.com    | Password: password123  
-- Username: demo_user    | Email: demo@example.com    | Password: password123
--
-- You can log in with any of these accounts using either username or email

USE expense_tracker;

-- Insert sample users (all passwords are 'password123')
INSERT INTO users (username, email, password_hash) VALUES
('john_doe', 'john@example.com', '$2y$10$ptySHIZDiZbBq9VLH1JJVuovopPkVpZBvjT7vhzwuU8XRXaTQA/tS'),
('jane_smith', 'jane@example.com', '$2y$10$GXRCKRaMLrTraSmNwoxlGeH3n05yEChyeuNOlsvkFewoZiP5AQVZW'),
('demo_user', 'demo@example.com', '$2y$10$T8xAf7HIhNu9f/JOI2J1Gu80jWMQuS9I.ys46NOcdp3uy1eLWf42i');

-- Insert sample expenses for user 1 (john_doe)
INSERT INTO expenses (user_id, category_id, amount, description, expense_date) VALUES
(1, 1, 25.50, 'Lunch at Italian restaurant', '2024-01-15'),
(1, 1, 85.30, 'Weekly groceries', '2024-01-16'),
(1, 2, 45.00, 'Gas for car', '2024-01-17'),
(1, 3, 120.00, 'New running shoes', '2024-01-18'),
(1, 4, 15.00, 'Movie ticket', '2024-01-19'),
(1, 5, 150.00, 'Electricity bill', '2024-01-20'),
(1, 1, 32.75, 'Dinner with friends', '2024-01-21'),
(1, 2, 12.50, 'Bus fare', '2024-01-22'),
(1, 6, 75.00, 'Doctor visit', '2024-01-23'),
(1, 1, 18.25, 'Coffee and pastry', '2024-01-24');

-- Insert sample expenses for user 2 (jane_smith)
INSERT INTO expenses (user_id, category_id, amount, description, expense_date) VALUES
(2, 1, 42.80, 'Breakfast meeting', '2024-01-15'),
(2, 3, 89.99, 'Online shopping - clothes', '2024-01-16'),
(2, 4, 25.00, 'Concert ticket', '2024-01-17'),
(2, 5, 95.00, 'Internet bill', '2024-01-18'),
(2, 7, 199.00, 'Online course', '2024-01-19'),
(2, 1, 67.45, 'Grocery shopping', '2024-01-20'),
(2, 2, 35.00, 'Taxi ride', '2024-01-21'),
(2, 8, 450.00, 'Weekend getaway hotel', '2024-01-22'),
(2, 9, 125.00, 'Home decor items', '2024-01-23'),
(2, 10, 22.50, 'Miscellaneous expenses', '2024-01-24');

-- Insert some recent expenses for demo purposes
INSERT INTO expenses (user_id, category_id, amount, description, expense_date) VALUES
(1, 1, 28.90, 'Lunch today', CURDATE()),
(1, 2, 55.00, 'Gas fill-up', CURDATE() - INTERVAL 1 DAY),
(2, 1, 15.75, 'Coffee shop', CURDATE()),
(2, 4, 35.00, 'Streaming service', CURDATE() - INTERVAL 2 DAY);

